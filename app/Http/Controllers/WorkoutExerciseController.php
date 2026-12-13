<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Workout;
use App\Models\WorkoutExercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class WorkoutExerciseController extends Controller
{
    public function store(Request $request, Workout $workout)
    {
        Gate::authorize('update', $workout);

        $data = $request->validate([
            'exercise_id' => ['required', 'integer'],
        ]);

        $exercise = Exercise::whereKey($data['exercise_id'])
            ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $request->user()->id))
            ->firstOrFail();

        DB::transaction(function () use ($workout, $exercise) {
            $next = (WorkoutExercise::where('workout_id', $workout->id)->max('sort_order') ?? -1) + 1;

            $we = $workout->workoutExercises()->create([
                'exercise_id' => $exercise->id,
                'sort_order' => $next,
            ]);

            for ($i = 1; $i <= 3; $i++) {
                $we->sets()->create(['set_number' => $i]);
            }
        });

        return back()->with('status', $exercise->name.' added.');
    }

    public function destroy(WorkoutExercise $workoutExercise)
    {
        Gate::authorize('update', $workoutExercise->workout);

        $workoutExercise->delete();

        return response()->noContent();
    }
}