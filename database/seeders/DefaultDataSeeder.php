<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\TemplateExercise;
use App\Models\WorkoutTemplate;
use Illuminate\Database\Seeder;

class DefaultDataSeeder extends Seeder
{
    public function run(): void
    {
        $exercises = [
            'Bench Press' => 'Chest',
            'Incline Dumbbell Press' => 'Chest',
            'Squat' => 'Legs',
            'Leg Press' => 'Legs',
            'Deadlift' => 'Back',
            'Romanian Deadlift' => 'Legs',
            'Overhead Press' => 'Shoulders',
            'Barbell Row' => 'Back',
            'Lat Pulldown' => 'Back',
            'Pull Up' => 'Back',
            'Bicep Curl' => 'Arms',
            'Tricep Pushdown' => 'Arms',
            'Plank' => 'Core',
        ];

        foreach ($exercises as $name => $group) {
            Exercise::firstOrCreate(
                ['name' => $name, 'user_id' => null],
                ['muscle_group' => $group, 'is_default' => true]
            );
        }

        // Push/Pull/Legs dipecah jadi 3 template (1 template = 1 hari latihan)
        $templates = [
            'Push Day' => ['Bench Press', 'Incline Dumbbell Press', 'Overhead Press', 'Tricep Pushdown'],
            'Pull Day' => ['Deadlift', 'Barbell Row', 'Lat Pulldown', 'Pull Up', 'Bicep Curl'],
            'Leg Day' => ['Squat', 'Leg Press', 'Romanian Deadlift', 'Plank'],
            'Upper Body' => ['Bench Press', 'Barbell Row', 'Overhead Press', 'Lat Pulldown', 'Bicep Curl', 'Tricep Pushdown'],
            'Lower Body' => ['Squat', 'Romanian Deadlift', 'Leg Press', 'Plank'],
            'Full Body' => ['Squat', 'Bench Press', 'Barbell Row', 'Overhead Press', 'Plank'],
        ];

        foreach ($templates as $templateName => $list) {
            $template = WorkoutTemplate::firstOrCreate(['name' => $templateName, 'user_id' => null]);

            foreach ($list as $i => $exerciseName) {
                TemplateExercise::firstOrCreate(
                    [
                        'template_id' => $template->id,
                        'exercise_id' => Exercise::where('name', $exerciseName)->whereNull('user_id')->value('id'),
                    ],
                    ['sort_order' => $i]
                );
            }
        }
    }
}