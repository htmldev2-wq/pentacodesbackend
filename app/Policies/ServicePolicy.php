<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;

class ServicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage-content');
    }

    public function view(User $user, Service $service): bool
    {
        return $user->can('manage-content');
    }

    public function create(User $user): bool
    {
        return $user->can('manage-content');
    }

    public function update(User $user, Service $service): bool
    {
        return $user->can('manage-content');
    }

    public function delete(User $user, Service $service): bool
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
