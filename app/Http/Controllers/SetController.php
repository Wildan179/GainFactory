<?php

namespace App\Http\Controllers;

use App\Models\WorkoutExercise;
use App\Models\WorkoutSet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SetController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'workout_exercise_id' => ['required', 'integer', 'exists:workout_exercises,id'],
        ]);

        $we = WorkoutExercise::with('workout')->findOrFail($data['workout_exercise_id']);
        Gate::authorize('update', $we->workout);

        $last = WorkoutSet::where('workout_exercise_id', $we->id)->orderByDesc('set_number')->first();

        $set = $we->sets()->create([
            'set_number' => ($last?->set_number ?? 0) + 1,
            'reps' => $last?->reps ?? 0,
            'weight_kg' => $last?->weight_kg ?? 0,
        ]);

        return response()->json($this->payload($set->fresh()), 201);
    }

    public function update(Request $request, WorkoutSet $set)
    {
        Gate::authorize('update', $set->workoutExercise->workout);

        $data = $request->validate([
            'reps' => ['sometimes', 'integer', 'min:0', 'max:1000'],
            'weight_kg' => ['sometimes', 'numeric', 'min:0', 'max:9999.99'],
            'is_done' => ['sometimes', 'boolean'],
        ]);

        $set->update($data);

        return response()->json($this->payload($set->fresh()));
    }

    public function destroy(WorkoutSet $set)
    {
        Gate::authorize('update', $set->workoutExercise->workout);

        $set->delete();

        return response()->noContent();
    }

    private function payload(WorkoutSet $set): array
    {
        return [
            'id' => $set->id,
            'set_number' => $set->set_number,
            'reps' => (int) $set->reps,
            'weight_kg' => (float) $set->weight_kg,
            'is_done' => (bool) $set->is_done,
        ];
    }
}
