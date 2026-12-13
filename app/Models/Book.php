<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // walang cover_path: sa controller ito ise-set matapos ang validated upload
    protected $fillable = ['title', 'author', 'isbn', 'category', 'description', 'copies'];

    public function borrowings() { return $this->hasMany(Borrowing::class); }

    public function availableCopies(): int
    {
        $taken = $this->borrowings()->whereIn('status', ['pending', 'borrowed'])->count();
        return max(0, $this->copies - $taken);
    }
}
