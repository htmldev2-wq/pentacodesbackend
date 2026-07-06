<?php

namespace App\Policies;

use App\Models\Testimonial;
use App\Models\User;

class TestimonialPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage-content');
    }

    public function view(User $user, Testimonial $testimonial): bool
    {
        return $user->can('manage-content');
    }

    public function create(User $user): bool
    {
        return $user->can('manage-content');
    }

    public function update(User $user, Testimonial $testimonial): bool
    {
        return $user->can('manage-content');
    }

    public function delete(User $user, Testimonial $testimonial): bool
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
