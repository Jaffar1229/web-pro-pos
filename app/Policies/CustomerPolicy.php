<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    /** Determine whether the user can view any customers. */
    public function viewAny(?User $user): bool
    {
        return $user !== null;
    }

    /** Determine whether the user can view the customer. */
    public function view(?User $user, Customer $customer): bool
    {
        return $user !== null;
    }

    /** Determine whether the user can create customers. */
    public function create(User $user): bool
    {
        // any authenticated user may add customers
        return $user !== null;
    }

    /** Determine whether the user can update the customer. */
    public function update(User $user, Customer $customer): bool
    {
        return in_array($user->role, ['admin', 'cashier']);
    }

    /** Determine whether the user can delete the customer. */
    public function delete(User $user, Customer $customer): bool
    {
        return $user->role === 'admin';
    }
}
