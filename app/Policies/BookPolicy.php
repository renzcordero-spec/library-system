<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Book;

class BookPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isLibrarian();
    }

    public function view(User $user, Book $book): bool
    {
        return $user->isAdmin() || $user->isLibrarian();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isLibrarian();
    }

    public function update(User $user, Book $book): bool
    {
        return $user->isAdmin() || $user->isLibrarian();
    }

    public function delete(User $user, Book $book): bool
    {
        return $user->isAdmin() || $user->isLibrarian();
    }
}