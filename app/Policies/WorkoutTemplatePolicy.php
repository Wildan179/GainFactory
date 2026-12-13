<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WorkoutTemplate;

class WorkoutTemplatePolicy
{
    public function delete(User $user, WorkoutTemplate $template): bool
    {
        return $template->user_id !== null && $template->user_id === $user->id;
    }
}