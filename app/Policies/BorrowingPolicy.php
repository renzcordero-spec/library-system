<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Borrowing;

class BorrowingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isLibrarian();
    }

    public function view(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() || $user->isLibrarian();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isLibrarian();
    }

    public function update(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() || $user->isLibrarian();
    }

    public function delete(User $user, Borrowing $borrowing): bool
    {
        return $user->isAdmin() || $user->isLibrarian();
    }
}