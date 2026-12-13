<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Gate, Storage};
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    // SEARCH / FILTER (attack surface #1)
    public function index(Request $request)
    {
        $data = $request->validate([
            'q'        => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:50'],
        ]);

        $q = isset($data['q']) ? addcslashes($data['q'], '%_\\') : null; // escape LIKE wildcards

        $books = Book::query()
            ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('author', 'like', "%{$q}%")
                  ->orWhere('isbn', 'like', "%{$q}%");
            }))
            ->when($data['category'] ?? null, fn ($query, $c) => $query->where('category', $c))
            ->orderBy('title')->paginate(9)->withQueryString();

        $categories = Book::query()->distinct()->orderBy('category')->pluck('category');

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        Gate::authorize('create', Book::class);
        return view('books.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Book::class);

        $book = new Book($this->validated($request));
        if ($request->hasFile('cover')) {
            $book->cover_path = $request->file('cover')->store('covers'); // private disk, random name
        }
        $book->save();

        return redirect()->route('books.index')->with('status', 'Book added.');
    }

    public function show(Book $book) { return view('books.show', compact('book')); }

    public function edit(Book $book)
    {
        Gate::authorize('update', $book);
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        Gate::authorize('update', $book);
        $book->fill($this->validated($request, $book));

        if ($request->hasFile('cover')) {
            if ($book->cover_path) Storage::delete($book->cover_path);
            $book->cover_path = $request->file('cover')->store('covers');
        }
        $book->save();

        return redirect()->route('books.show', $book)->with('status', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        Gate::authorize('delete', $book);
        if ($book->cover_path) Storage::delete($book->cover_path);
        $book->delete();

        return redirect()->route('books.index')->with('status', 'Book deleted.');
    }

    // Secure serving ng private upload
    public function cover(Book $book)
    {
        abort_unless($book->cover_path && Storage::exists($book->cover_path), 404);
        return Storage::response($book->cover_path, null, ['X-Content-Type-Options' => 'nosniff']);
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:150'],
            'author'      => ['required', 'string', 'max:100'],
            'isbn'        => ['required', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($book?->id)],
            'category'    => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:2000'],
            'copies'      => ['required', 'integer', 'min:1', 'max:100'],
            // FILE UPLOAD (attack surface #2)
            'cover'       => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'mimetypes:image/jpeg,image/png',
                              'max:2048', 'dimensions:max_width=4000,max_height=4000'],
        ]);
        unset($data['cover']); // hiwalay ang file handling
        return $data;
    }
}
