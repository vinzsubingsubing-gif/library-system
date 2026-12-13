<?php

namespace Database\Seeders;

use App\Models\{Book, Borrowing, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $make = function (string $name, string $email, string $role) {
            $u = new User(['name' => $name, 'email' => $email, 'password' => 'Staging#Pass2026!']); // auto-hashed
            $u->role = $role;
            $u->save();
            return $u;
        };

        $make('Admin Librarian', 'admin@library.test', 'admin');
        $u1 = $make('User One', 'user1@library.test', 'user');
        $u2 = $make('User Two', 'user2@library.test', 'user');

        $books = [
            ['Clean Code', 'Robert C. Martin', '9780132350884', 'Programming', 3],
            ['Introduction to Algorithms', 'Thomas H. Cormen', '9780262046305', 'Computer Science', 2],
            ['Noli Me Tangere', 'Jose Rizal', '9780140390032', 'Literature', 4],
            ['Computer Networking', 'James Kurose', '9780136681557', 'Networking', 2],
            ['Web Application Hacker\'s Handbook', 'Dafydd Stuttard', '9781118026472', 'Security', 1],
        ];
        $created = [];
        foreach ($books as [$title, $author, $isbn, $cat, $copies]) {
            $created[] = Book::create([
                'title' => $title, 'author' => $author, 'isbn' => $isbn,
                'category' => $cat, 'description' => 'Sample seeded book.', 'copies' => $copies,
            ]);
        }

        foreach ([[$u1, $created[0], 'borrowed'], [$u2, $created[2], 'pending']] as [$user, $book, $status]) {
            $b = new Borrowing(['due_date' => now()->addDays(7), 'notes' => 'Seeded record']);
            $b->user_id = $user->id;
            $b->book_id = $book->id;
            $b->status = $status;
            $b->save();
        }
    }
}
