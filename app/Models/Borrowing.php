<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    // walang user_id / book_id / status: controller ang nagse-set (iwas mass assignment)
    protected $fillable = ['due_date', 'notes'];

    protected function casts(): array
    {
        return ['due_date' => 'date'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function book() { return $this->belongsTo(Book::class); }
}
