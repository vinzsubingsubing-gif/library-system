<?php

namespace App\Policies;

use App\Models\{Book, User};

class BookPolicy
{
    // Admin = lahat ng aksyon
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool { return true; }
    public function view(User $user, Book $book): bool { return true; }

    // Standard users: read-only sa catalog
    public function create(User $user): bool { return false; }
    public function update(User $user, Book $book): bool { return false; }
    public function delete(User $user, Book $book): bool { return false; }
}
