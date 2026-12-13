<?php

namespace App\Services;

use App\Models\BodyMetric;
use App\Models\Exercise;
use App\Models\User;
use App\Models\WorkoutSet;
use Illuminate\Support\Facades\Http;

class CoachService
{
    private const SYSTEM = <<<'TXT'
You are Gain Factory's gym coach. Be concise and practical: short paragraphs, simple language, no filler.
Base your answers on the user's training data below. If the data is missing or too thin, say so and give general guidance instead of inventing numbers.
Never give medical diagnoses. If the user mentions pain, injury, dizziness, or similar, recommend seeing a doctor or physiotherapist.
Reply in English. Use kg.
TXT;

    /** @param array<int, array{role:string, content:string}> $messages */
    public function reply(User $user, array $messages): string
    {
        $model = config('services.gemini.model');

        $contents = array_map(fn ($m) => [
            'role' => $m['role'] === 'assistant' ? 'model' : 'user',
            'parts' => [['text' => $m['content']]],
        ], $messages);

        $res = Http::withHeaders(['x-goog-api-key' => (string) config('services.gemini.key')])
            ->timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                'systemInstruction' => [
                    'parts' => [['text' => self::SYSTEM."\n\nUser training data:\n".$this->context($user)]],
                ],
                'contents' => $contents,
                'generationConfig' => ['maxOutputTokens' => 1024],
            ])
            ->throw();

        $text = trim((string) $res->json('candidates.0.content.parts.0.text'));

        if ($text === '') {
            throw new \RuntimeException('Empty AI response');
        }

        return mb_substr($text, 0, 4000);
    }

    private function context(User $user): string
    {
        $base = fn () => WorkoutSet::query()
            ->join('workout_exercises', 'workout_exercises.id', '=', 'sets.workout_exercise_id')
            ->join('workouts', 'workouts.id', '=', 'workout_exercises.workout_id')
            ->where('workouts.user_id', $user->id)
            ->where('workouts.status', 'done')
            ->where('sets.is_done', true);

        $lines = [];

        $sessions = $user->workouts()
            ->where('status', 'done')
            ->where('date', '>=', today()->subDays(6)->toDateString())
            ->count();
        $lines[] = "Sessions completed in the last 7 days: {$sessions}";

        $recent = $base()
            ->selectRaw('workout_exercises.exercise_id as eid, MAX(workouts.date) as last_date')
            ->groupBy('workout_exercises.exercise_id')
            ->orderByDesc('last_date')
            ->limit(5)
            ->get();

        $names = Exercise::whereIn('id', $recent->pluck('eid'))->pluck('name', 'id');

        if ($recent->isNotEmpty()) {
            $lines[] = 'Latest top set per main exercise:';
            foreach ($recent as $r) {
                $top = $base()
                    ->where('workout_exercises.exercise_id', $r->eid)
                    ->whereDate('workouts.date', $r->last_date)
                    ->orderByDesc('sets.weight_kg')
                    ->orderByDesc('sets.reps')
                    ->select('sets.weight_kg', 'sets.reps')
                    ->first();

                if ($top) {
                    $lines[] = '- '.($names[$r->eid] ?? 'Exercise').': '.((float) $top->weight_kg).' kg x '.$top->reps.' ('.$r->last_date.')';
                }
            }
        } else {
            $lines[] = 'No completed workouts yet.';
        }

        $prs = $base()
            ->where('sets.is_pr', true)
            ->orderByDesc('workouts.date')
            ->limit(5)
            ->select('workout_exercises.exercise_id', 'sets.weight_kg', 'sets.reps', 'workouts.date')
            ->get();

        if ($prs->isNotEmpty()) {
            $prNames = Exercise::whereIn('id', $prs->pluck('exercise_id'))->pluck('name', 'id');
            $lines[] = 'Latest PRs:';
            foreach ($prs as $p) {
                $lines[] = '- '.($prNames[$p->exercise_id] ?? 'Exercise').': '.((float) $p->weight_kg).' kg x '.$p->reps.' ('.substr((string) $p->date, 0, 10).')';
            }
        }

        $body = BodyMetric::where('user_id', $user->id)
            ->where('date', '>=', today()->subDays(30)->toDateString())
            ->orderBy('date')->orderBy('id')
            ->get();

        if ($body->count() >= 2) {
            $first = $body->first();
            $last = $body->last();
            $lines[] = 'Body weight (last 30 days): '.$first->weight_kg.' kg ('.$first->date->toDateString().') -> '.$last->weight_kg.' kg ('.$last->date->toDateString().')';
        } elseif ($body->count() === 1) {
            $lines[] = 'Latest body weight: '.$body->first()->weight_kg.' kg ('.$body->first()->date->toDateString().')';
        }

        return implode("\n", $lines);
    }
}