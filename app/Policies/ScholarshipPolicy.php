<?php

namespace App\Policies;

use App\Models\Scholarship;
use App\Models\User;

class ScholarshipPolicy
{
    public function view(User $user, Scholarship $scholarship): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isProvider() && $user->provider?->id === $scholarship->provider_id) {
            return true;
        }

        return $scholarship->status === 'published';
    }

    public function create(User $user): bool
    {
        return $user->isProvider() && $user->provider !== null;
    }

    public function update(User $user, Scholarship $scholarship): bool
    {
        return $user->isProvider() && $user->provider?->id === $scholarship->provider_id;
    }

    public function delete(User $user, Scholarship $scholarship): bool
    {
        return $user->isAdmin() || ($user->isProvider() && $user->provider?->id === $scholarship->provider_id);
    }

    public function moderate(User $user, Scholarship $scholarship): bool
    {
        // Only admins can approve/reject; providers can never approve their own submissions
        return $user->isAdmin() && $scholarship->provider?->user_id !== $user->id;
    }
}
