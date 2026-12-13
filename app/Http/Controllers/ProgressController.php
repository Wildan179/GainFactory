<?php

namespace App\Http\Controllers;

use App\Models\BodyMetric;
use App\Models\Exercise;
use App\Models\WorkoutSet;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ProgressController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $base = fn () => WorkoutSet::query()
            ->join('workout_exercises', 'workout_exercises.id', '=', 'sets.workout_exercise_id')
            ->join('workouts', 'workouts.id', '=', 'workout_exercises.workout_id')
            ->where('workouts.user_id', $user->id)
            ->where('workouts.status', 'done')
            ->where('sets.is_done', true);

        // Exercises the user has actually trained
        $exerciseIds = $base()->distinct()->pluck('workout_exercises.exercise_id');
        $exercises = Exercise::whereIn('id', $exerciseIds)->orderBy('name')->pluck('name', 'id');

        $selected = (int) $request->query('exercise');
        if (! $exercises->has($selected)) {
            $selected = $exercises->keys()->first();
        }

        // Strength: max weight per workout date
        $strengthLabels = [];
        $strengthData = [];
        if ($selected) {
            $rows = $base()
                ->where('workout_exercises.exercise_id', $selected)
                ->selectRaw('workouts.date as d, MAX(sets.weight_kg) as w')
                ->groupBy('workouts.date')
                ->orderBy('workouts.date')
                ->get();

            foreach ($rows as $r) {
                $strengthLabels[] = Carbon::parse($r->d)->format('d M');
                $strengthData[] = (float) $r->w;
            }
        }

        // Volume: last 12 weeks
        $firstWeek = today()->startOfWeek()->subWeeks(11);
        $weeks = [];
        for ($i = 0; $i < 12; $i++) {
            $weeks[$firstWeek->copy()->addWeeks($i)->toDateString()] = 0.0;
        }

        $volumeRows = $base()
            ->where('workouts.date', '>=', $firstWeek->toDateString())
            ->selectRaw('workouts.date as d, SUM(sets.reps * sets.weight_kg) as v')
            ->groupBy('workouts.date')
            ->get();

        foreach ($volumeRows as $r) {
            $key = Carbon::parse($r->d)->startOfWeek()->toDateString();
            if (isset($weeks[$key])) {
                $weeks[$key] += (float) $r->v;
            }
        }

        $volumeLabels = array_map(fn ($d) => Carbon::parse($d)->format('d M'), array_keys($weeks));
        $volumeData = array_map(fn ($v) => round($v, 2), array_values($weeks));

        // Personal records: heaviest set per exercise (tie-break: more reps, then earlier date)
        $prRows = $base()
            ->where('sets.weight_kg', '>', 0)
            ->select('workout_exercises.exercise_id', 'sets.weight_kg', 'sets.reps', 'workouts.date')
            ->get()
            ->groupBy('exercise_id')
            ->map(fn ($g) => $g->sort(fn ($a, $b) => [(float) $b->weight_kg, $b->reps, $a->date] <=> [(float) $a->weight_kg, $a->reps, $b->date])->first());

        $prNames = Exercise::whereIn('id', $prRows->keys())->pluck('name', 'id');
        $records = $prRows
            ->map(fn ($r, $id) => [
                'name' => $prNames[$id] ?? '-',
                'weight' => (float) $r->weight_kg,
                'reps' => (int) $r->reps,
                'date' => Carbon::parse($r->date),
            ])
            ->sortBy('name')
            ->values();

        // Body
        $bodyAll = BodyMetric::where('user_id', $user->id)->orderBy('date')->orderBy('id')->get();
        $bodyChart = $bodyAll->take(-90);
        $bodyLabels = $bodyChart->map(fn ($m) => $m->date->format('d M'))->all();
        $bodyData = $bodyChart->pluck('weight_kg')->all();
        $bodyRecent = $bodyAll->reverse()->take(10)->values();

        $tab = in_array($request->query('tab'), ['strength', 'volume', 'body'], true)
            ? $request->query('tab')
            : 'strength';

        return view('progress', compact(
            'tab', 'exercises', 'selected', 'strengthLabels', 'strengthData',
            'volumeLabels', 'volumeData', 'records', 'bodyLabels', 'bodyData', 'bodyRecent'
        ));
    }
}