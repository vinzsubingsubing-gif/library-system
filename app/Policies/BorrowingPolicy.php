<?php

namespace App\Policies;

use App\Models\{Borrowing, User};

class BorrowingPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    // Ownership check (anti-IDOR): sariling record lang, at habang pending pa
    public function update(User $user, Borrowing $borrowing): bool
    {
        return $user->id === $borrowing->user_id && $borrowing->status === 'pending';
    }

    public function delete(User $user, Borrowing $borrowing): bool
    {
        return $user->id === $borrowing->user_id && $borrowing->status === 'pending';
    }
}
