<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use App\Models\WorkoutTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TemplateController extends Controller
{
    public function store(Request $request, Workout $workout)
    {
        Gate::authorize('view', $workout);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $workout->load('workoutExercises');

        if ($workout->workoutExercises->isEmpty()) {
            return back()->withErrors(['name' => 'Add at least one exercise before saving a template.']);
        }

        DB::transaction(function () use ($request, $workout, $data) {
            $template = WorkoutTemplate::create([
                'user_id' => $request->user()->id,
                'name' => $data['name'],
            ]);

            foreach ($workout->workoutExercises as $i => $we) {
                $template->templateExercises()->create([
                    'exercise_id' => $we->exercise_id,
                    'sort_order' => $i,
                ]);
            }
        });

        return back()->with('status', 'Template saved.');
    }

    public function destroy(WorkoutTemplate $template)
    {
        Gate::authorize('delete', $template);

        $template->delete();

        return back()->with('status', 'Template deleted.');
    }
}