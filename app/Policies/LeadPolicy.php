<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'editor']);
    }

    public function view(User $user, Lead $lead): bool
    {
        return $user->hasAnyRole(['admin', 'editor']);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Lead $lead): bool
    {
        return false;
    }

    public function delete(User $user, Lead $lead): bool
    {
        return $user->can('manage-leads');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('manage-leads');
    }

    public function forceDelete(User $user, Lead $lead): bool
    {
        return $user->can('manage-leads');
    }

    public function restore(User $user, Lead $lead): bool
    {
        return $user->can('manage-leads');
    }
}
