<?php

namespace App\Policies;

use App\Models\TeamStat;
use App\Models\User;

class TeamStatPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage-content');
    }

    public function view(User $user, TeamStat $teamStat): bool
    {
        return $user->can('manage-content');
    }

    public function create(User $user): bool
    {
        return $user->can('manage-content');
    }

    public function update(User $user, TeamStat $teamStat): bool
    {
        return $user->can('manage-content');
    }

    public function delete(User $user, TeamStat $teamStat): bool
    {
        return $user->can('manage-content');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('manage-content');
    }

    public function reorder(User $user): bool
    {
        return $user->can('manage-content');
    }
}
