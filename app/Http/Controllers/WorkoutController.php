<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkoutRequest;
use App\Http\Requests\UpdateWorkoutRequest;
use App\Models\Exercise;
use App\Models\Workout;
use App\Models\WorkoutExercise;
use App\Models\WorkoutSet;
use App\Models\WorkoutTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class WorkoutController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = today()->toDateString();

        $upcoming = $user->workouts()->withCount('workoutExercises')
            ->where('date', '>=', $today)->orderBy('date')->orderBy('id')->get();

        $past = $user->workouts()->withCount('workoutExercises')
            ->where('date', '<', $today)->orderByDesc('date')->limit(30)->get();

        $month = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $request->query('month'))
            ? Carbon::createFromFormat('!Y-m', $request->query('month'))
            : now()->startOfMonth();

        $gridStart = $month->copy()->startOfWeek();
        $gridEnd = $month->copy()->endOfMonth()->endOfWeek();

        $byDate = $user->workouts()
            ->whereBetween('date', [$gridStart->toDateString(), $gridEnd->toDateString()])
            ->get()
            ->groupBy(fn ($w) => $w->date->toDateString());

        $templates = WorkoutTemplate::where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $user->id))
            ->orderBy('name')->pluck('name', 'id')->all();

        $templateOptions = ['' => 'Empty workout'] + $templates;

        $templateList = WorkoutTemplate::where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $user->id))
            ->with('templateExercises.exercise')
            ->orderBy('name')
            ->get();

        return view('schedule', compact(
            'upcoming', 'past', 'month', 'gridStart', 'gridEnd', 'byDate', 'templateOptions', 'templateList'
        ));
    }

    public function store(StoreWorkoutRequest $request)
    {
        $user = $request->user();
        $template = null;

        if ($request->filled('template_id')) {
            $template = WorkoutTemplate::whereKey($request->template_id)
                ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $user->id))
                ->with('templateExercises')
                ->firstOrFail();
        }

        DB::transaction(function () use ($request, $user, $template) {
            $workout = $user->workouts()->create([
                'name' => $request->input('name') ?: ($template?->name ?? 'Workout'),
                'date' => $request->input('date'),
            ]);

            foreach ($template?->templateExercises ?? [] as $te) {
                $we = $workout->workoutExercises()->create([
                    'exercise_id' => $te->exercise_id,
                    'sort_order' => $te->sort_order,
                ]);

                for ($i = 1; $i <= 3; $i++) {
                    $we->sets()->create(['set_number' => $i]);
                }
            }
        });

        return redirect()->route('schedule')->with('status', 'Workout added.');
    }

    public function current(Request $request)
    {
        $pending = fn () => $request->user()->workouts()->where('status', 'pending');

        $workout = $pending()->whereDate('date', today())->first()
            ?? $pending()->where('date', '>', today())->orderBy('date')->first()
            ?? $pending()->where('date', '<', today())->orderByDesc('date')->first();

        return $workout
            ? redirect()->route('workouts.show', $workout)
            : redirect()->route('schedule')->with('status', 'No pending workout. Add one first.');
    }

    public function show(Workout $workout)
    {
        Gate::authorize('view', $workout);

        if ($workout->status === 'pending' && ! $workout->started_at && $workout->date->lte(today())) {
            $workout->update(['started_at' => now()]);
        }

        $workout->load(['workoutExercises.exercise', 'workoutExercises.sets']);
        $previous = $this->previousSets($workout);

        $exerciseOptions = Exercise::where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $workout->user_id))
            ->orderBy('name')->pluck('name', 'id')->all();

        $data = [
            'startedAt' => $workout->started_at?->timestamp,
            'finishedAt' => $workout->finished_at?->timestamp,
            'setsUrl' => url('/sets'),
            'exercisesUrl' => url('/workout-exercises'),
            'exercises' => $workout->workoutExercises->map(fn ($we) => [
                'id' => $we->id,
                'name' => $we->exercise->name,
                'previous' => (object) ($previous[$we->id] ?? []),
                'sets' => $we->sets->map(fn ($s) => [
                    'id' => $s->id,
                    'set_number' => $s->set_number,
                    'reps' => (int) $s->reps,
                    'weight_kg' => (float) $s->weight_kg,
                    'is_done' => (bool) $s->is_done,
                    'is_pr' => (bool) $s->is_pr,
                ])->values(),
            ])->values(),
        ];

        return view('log', compact('workout', 'data', 'exerciseOptions'));
    }

    public function update(UpdateWorkoutRequest $request, Workout $workout)
    {
        Gate::authorize('update', $workout);

        $workout->update($request->validated());

        return back()->with('status', 'Workout updated.');
    }

    public function finish(Workout $workout)
    {
        Gate::authorize('update', $workout);

        $volume = WorkoutSet::query()
            ->whereHas('workoutExercise', fn ($q) => $q->where('workout_id', $workout->id))
            ->where('is_done', true)
            ->selectRaw('COALESCE(SUM(reps * weight_kg), 0) as v')
            ->value('v');

        $workout->update([
            'status' => 'done',
            'started_at' => $workout->started_at ?? now(),
            'finished_at' => now(),
        ]);

        $prs = $this->markPrs($workout);

        $message = 'Workout finished. Volume: '.number_format((float) $volume, 0).' kg.';
        if ($prs > 0) {
            $message .= ' '.$prs.' new PR'.($prs > 1 ? 's' : '').'!';
        }

        return redirect()->route('schedule')->with('status', $message);
    }

    public function destroy(Workout $workout)
    {
        Gate::authorize('delete', $workout);

        $workout->delete();

        return back()->with('status', 'Workout deleted.');
    }

    private function previousSets(Workout $workout): array
    {
        $result = [];

        foreach ($workout->workoutExercises as $we) {
            $prev = WorkoutExercise::query()
                ->join('workouts', 'workouts.id', '=', 'workout_exercises.workout_id')
                ->where('workouts.user_id', $workout->user_id)
                ->where('workouts.status', 'done')
                ->where('workouts.id', '!=', $workout->id)
                ->where('workouts.date', '<=', $workout->date->toDateString())
                ->where('workout_exercises.exercise_id', $we->exercise_id)
                ->orderByDesc('workouts.date')
                ->orderByDesc('workouts.id')
                ->select('workout_exercises.*')
                ->with(['sets' => fn ($q) => $q->where('is_done', true)])
                ->first();

            $result[$we->id] = $prev
                ? $prev->sets->mapWithKeys(fn ($s) => [
                    $s->set_number => ((float) $s->weight_kg).'kg × '.$s->reps,
                ])->all()
                : [];
        }

        return $result;
    }

    private function markPrs(Workout $workout): int
    {
        $workout->load('workoutExercises.sets');
        $count = 0;

        foreach ($workout->workoutExercises as $we) {
            WorkoutSet::where('workout_exercise_id', $we->id)->update(['is_pr' => false]);

            $prior = WorkoutSet::query()
                ->join('workout_exercises', 'workout_exercises.id', '=', 'sets.workout_exercise_id')
                ->join('workouts', 'workouts.id', '=', 'workout_exercises.workout_id')
                ->where('workouts.user_id', $workout->user_id)
                ->where('workouts.status', 'done')
                ->where('workouts.id', '!=', $workout->id)
                ->where('workout_exercises.exercise_id', $we->exercise_id)
                ->where('sets.is_done', true)
                ->orderByDesc('sets.weight_kg')
                ->orderByDesc('sets.reps')
                ->select('sets.weight_kg', 'sets.reps')
                ->first();

            if (! $prior) {
                continue;
            }

            $best = $we->sets->where('is_done', true)
                ->sort(fn ($a, $b) => [(float) $b->weight_kg, $b->reps] <=> [(float) $a->weight_kg, $a->reps])
                ->first();

            if (! $best || (float) $best->weight_kg <= 0) {
                continue;
            }

            $w = (float) $best->weight_kg;
            $pw = (float) $prior->weight_kg;

            if ($w > $pw || ($w == $pw && $best->reps > $prior->reps)) {
                $best->update(['is_pr' => true]);
                $count++;
            }
        }

        return $count;
    }
}