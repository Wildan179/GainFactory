<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkoutTemplate extends Model
{
    protected $guarded = [];

    public function templateExercises(): HasMany
    {
        return $this->hasMany(TemplateExercise::class, 'template_id')->orderBy('sort_order');
    }
}