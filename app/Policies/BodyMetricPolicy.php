<?php

namespace App\Policies;

use App\Models\BodyMetric;
use App\Models\User;

class BodyMetricPolicy
{
    public function delete(User $user, BodyMetric $bodyMetric): bool
    {
        return $user->id === $bodyMetric->user_id;
    }
}