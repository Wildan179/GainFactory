<?php

namespace App\Http\Controllers;

use App\Models\WorkoutSet;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $today = today();
        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();

        // Stat: workouts this week
        $workoutsThisWeek = $user->workouts()
            ->where('status', 'done')
            ->whereBetween('date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->count();

        // Stat: streak
        $doneDates = $user->workouts()
            ->where('status', 'done')
            ->where('date', '<=', $today->toDateString())
            ->pluck('date')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->unique()
            ->flip()
            ->all();

        $cursor = $today->copy();
        if (! isset($doneDates[$cursor->toDateString()])) {
            $cursor->subDay();
        }
        $streak = 0;
        while (isset($doneDates[$cursor->toDateString()])) {
            $streak++;
            $cursor->subDay();
        }

        // Volume (done sets only)
        $volume = fn () => WorkoutSet::query()
            ->join('workout_exercises', 'workout_exercises.id', '=', 'sets.workout_exercise_id')
            ->join('workouts', 'workouts.id', '=', 'workout_exercises.workout_id')
            ->where('workouts.user_id', $user->id)
            ->where('sets.is_done', true);

        $totalVolume = (float) $volume()->sum(DB::raw('sets.reps * sets.weight_kg'));

        // Chart: last 7 days
        $from = $today->copy()->subDays(6);
        $daily = $volume()
            ->whereBetween('workouts.date', [$from->toDateString(), $today->toDateString()])
            ->selectRaw('workouts.date as d, SUM(sets.reps * sets.weight_kg) as v')
            ->groupBy('workouts.date')
            ->pluck('v', 'd');

        $chartLabels = [];
        $chartData = [];
        for ($d = $from->copy(); $d->lte($today); $d->addDay()) {
            $chartLabels[] = $d->format('D');
            $chartData[] = round((float) ($daily[$d->toDateString()] ?? 0), 2);
        }

        // Today's checklist
        $todayWorkouts = $user->workouts()
            ->whereDate('date', $today)
            ->with(['workoutExercises.exercise', 'workoutExercises.sets'])
            ->orderBy('id')
            ->get();

        // Weekly strip
        $weekWorkouts = $user->workouts()
            ->whereBetween('date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->get()
            ->groupBy(fn ($w) => $w->date->toDateString());

        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');

        return view('dashboard', [
            'greeting' => $greeting.', '.explode(' ', trim($user->name))[0],
            'workoutsThisWeek' => $workoutsThisWeek,
            'streak' => $streak,
            'totalVolume' => $totalVolume,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'todayWorkouts' => $todayWorkouts,
            'weekStart' => $weekStart,
            'weekWorkouts' => $weekWorkouts,
        ]);
    }
}