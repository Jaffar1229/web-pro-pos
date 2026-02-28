<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Category;

class CategoryPolicy
{
    /** Determine whether the user can view any categories. */
    public function viewAny(?User $user): bool
    {
        return $user !== null; // any authenticated user
    }

    /** Determine whether the user can view the category. */
    public function view(?User $user, Category $category): bool
    {
        return $user !== null; // any authenticated user
    }

    /** Determine whether the user can create categories. */
    public function create(User $user): bool
    {
        // allow admins and staff to create categories (cashiers typically shouldn't manage inventory)
        return in_array($user->role, ['admin', 'staff']);
    }

    /** Determine whether the user can update the category. */
    public function update(User $user, Category $category): bool
    {
        return $user->role === 'admin';
    }

    /** Determine whether the user can delete the category. */
    public function delete(User $user, Category $category): bool
    {
        return $user->role === 'admin';
    }

    /** Restore and forceDelete can be restricted similarly if needed. */
}
