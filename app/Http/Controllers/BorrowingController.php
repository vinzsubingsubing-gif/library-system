<?php

namespace App\Http\Controllers;

use App\Models\{Book, Borrowing};
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'q'      => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,borrowed,returned,cancelled'],
        ]);
        $q = isset($data['q']) ? addcslashes($data['q'], '%_\\') : null;
        $me = $request->user();

        $borrowings = Borrowing::with(['book:id,title', 'user:id,name'])
            // User: sariling records lang. Admin: lahat.
            ->when(! $me->isAdmin(), fn ($query) => $query->where('user_id', $me->id))
            ->when($q, fn ($query) => $query->whereHas('book', fn ($b) => $b->where('title', 'like', "%{$q}%")))
            ->when($data['status'] ?? null, fn ($query, $s) => $query->where('status', $s))
            ->latest()->paginate(10)->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create(Request $request)
    {
        $request->validate(['book' => ['required', 'integer', 'exists:books,id']]);
        $book = Book::findOrFail($request->query('book'));
        return view('borrowings.create', compact('book'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id'  => ['required', 'integer', 'exists:books,id'],
            'due_date' => ['required', 'date', 'after:today', 'before:+31 days'],
            'notes'    => ['nullable', 'string', 'max:500'],
        ]);

        $book = Book::findOrFail($data['book_id']);
        $uid = $request->user()->id;

        if ($book->availableCopies() < 1) {
            return back()->withInput()->withErrors(['book_id' => 'No copies available.']);
        }
        if (Borrowing::where('user_id', $uid)->where('book_id', $book->id)
                ->whereIn('status', ['pending', 'borrowed'])->exists()) {
            return back()->withInput()->withErrors(['book_id' => 'You already have an active request for this book.']);
        }

        $b = new Borrowing(Arr::only($data, ['due_date', 'notes']));
        $b->user_id = $uid;          // galing sa session, hindi sa request
        $b->book_id = $book->id;
        $b->status  = 'pending';     // hindi pwedeng i-set ng user
        $b->save();

        return redirect()->route('borrowings.index')->with('status', 'Borrow request submitted.');
    }

    public function edit(Borrowing $borrowing)
    {
        Gate::authorize('update', $borrowing);
        $borrowing->load('book:id,title');
        return view('borrowings.edit', compact('borrowing'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        Gate::authorize('update', $borrowing);

        $rules = [
            'due_date' => ['required', 'date', 'before:+31 days'],
            'notes'    => ['nullable', 'string', 'max:500'],
        ];
        // Admin lang ang pwedeng magbago ng status
        if ($request->user()->isAdmin()) {
            $rules['status'] = ['required', 'in:pending,borrowed,returned,cancelled'];
        }
        $data = $request->validate($rules);

        $borrowing->fill(Arr::only($data, ['due_date', 'notes']));
        if (isset($data['status'])) $borrowing->status = $data['status'];
        $borrowing->save();

        return redirect()->route('borrowings.index')->with('status', 'Borrowing updated.');
    }

    public function destroy(Borrowing $borrowing)
    {
        Gate::authorize('delete', $borrowing);
        $borrowing->delete();
        return redirect()->route('borrowings.index')->with('status', 'Borrowing removed.');
    }
}
