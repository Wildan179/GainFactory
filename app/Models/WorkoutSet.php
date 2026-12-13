<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutSet extends Model
{
    protected $table = 'sets';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'is_done' => 'boolean',
            'is_pr' => 'boolean',
        ];
    }

    public function workoutExercise(): BelongsTo
    {
        return $this->belongsTo(WorkoutExercise::class);
    }
}