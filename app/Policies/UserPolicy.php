<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * View librarian accounts.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * View a librarian account.
     */
    public function view(
        User $user,
        User $account
    ): bool {
        return $user->role === 'admin'
            && $account->role === 'librarian';
    }

    /**
     * Register librarian accounts.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Update librarian accounts.
     */
    public function update(
        User $user,
        User $account
    ): bool {
        return $user->role === 'admin'
            && $account->role === 'librarian'
            && $user->id !== $account->id;
    }

    /**
     * Delete librarian accounts.
     */
    public function delete(
        User $user,
        User $account
    ): bool {
        return $user->role === 'admin'
            && $account->role === 'librarian'
            && $user->id !== $account->id;
    }
}
