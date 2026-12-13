<?php

use App\Models\{Book, Borrowing, User};
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function makeUser(string $role = 'user'): User {
    $u = User::factory()->create();
    $u->role = $role; $u->save();
    return $u;
}
function makeBook(string $title = 'Test Book'): Book {
    return Book::create(['title' => $title, 'author' => 'A', 'isbn' => (string) random_int(1000000000, 9999999999),
        'category' => 'Test', 'description' => 'd', 'copies' => 3]);
}
function makeBorrowing(User $owner, ?Book $book = null, string $status = 'pending'): Borrowing {
    $b = new Borrowing(['due_date' => now()->addDays(5), 'notes' => 'n']);
    $b->user_id = $owner->id; $b->book_id = ($book ?? makeBook())->id; $b->status = $status;
    $b->save();
    return $b;
}

it('blocks IDOR: user cannot edit/update/delete another user\'s borrowing', function () {
    $rec = makeBorrowing(makeUser());
    $attacker = makeUser();
    $this->actingAs($attacker)->get(route('borrowings.edit', $rec))->assertForbidden();
    $this->actingAs($attacker)->put(route('borrowings.update', $rec), ['due_date' => now()->addDays(3)->toDateString()])->assertForbidden();
    $this->actingAs($attacker)->delete(route('borrowings.destroy', $rec))->assertForbidden();
});

it('lets owner edit own pending borrowing', function () {
    $owner = makeUser();
    $this->actingAs($owner)->get(route('borrowings.edit', makeBorrowing($owner)))->assertOk();
});

it('lets admin manage any borrowing', function () {
    $this->actingAs(makeUser('admin'))->get(route('borrowings.edit', makeBorrowing(makeUser())))->assertOk();
});

it('ignores status tampering by a standard user', function () {
    $owner = makeUser();
    $rec = makeBorrowing($owner);
    $this->actingAs($owner)->put(route('borrowings.update', $rec), [
        'due_date' => now()->addDays(3)->toDateString(), 'status' => 'returned',
    ]);
    expect($rec->fresh()->status)->toBe('pending');
});

it('blocks standard user from managing books', function () {
    $u = makeUser();
    $this->actingAs($u)->get(route('books.create'))->assertForbidden();
    $this->actingAs($u)->post(route('books.store'), [
        'title' => 'x', 'author' => 'x', 'isbn' => '123', 'category' => 'x', 'copies' => 1,
    ])->assertForbidden();
    $this->actingAs($u)->delete(route('books.destroy', makeBook()))->assertForbidden();
});

it('blocks normal user from admin area', function () {
    $this->actingAs(makeUser())->get('/admin/users')->assertForbidden();
});

it('ignores role field on registration', function () {
    $this->post('/register', [
        'name' => 'Eve', 'email' => 'eve@test.test',
        'password' => 'Str0ng#Passw0rd!x', 'password_confirmation' => 'Str0ng#Passw0rd!x',
        'role' => 'admin',
    ]);
    expect(User::where('email', 'eve@test.test')->first()?->role)->toBe('user');
});

it('rejects weak passwords on registration', function () {
    $this->post('/register', [
        'name' => 'Weak', 'email' => 'weak@test.test',
        'password' => 'password', 'password_confirmation' => 'password',
    ])->assertSessionHasErrors('password');
});

it('rejects php / disguised file uploads (admin)', function () {
    Storage::fake('local');
    $this->actingAs(makeUser('admin'))->post(route('books.store'), [
        'title' => 'x', 'author' => 'x', 'isbn' => '999', 'category' => 'x', 'copies' => 1,
        'cover' => UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;'),
    ])->assertSessionHasErrors('cover');
});

it('escapes XSS in output', function () {
    makeBook('<script>alert(1)</script>');
    $this->actingAs(makeUser())->get(route('books.index'))
        ->assertDontSee('<script>alert(1)</script>', false);
});

it('survives SQLi-looking search', function () {
    $u = makeUser();
    $payload = urlencode("' OR '1'='1");
    $this->actingAs($u)->get('/books?q='.$payload)->assertOk();
    $this->actingAs($u)->get('/borrowings?q='.$payload)->assertOk();
});
