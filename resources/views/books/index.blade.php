<x-app-layout>
  <h1 class="s-title">Books</h1>

  @if (session('status')) <div class="s-flash">{{ session('status') }}</div> @endif

  {{-- SEARCH / FILTER --}}
  <form method="GET" action="{{ route('books.index') }}" class="s-bar">
    <input name="q" value="{{ request('q') }}" maxlength="100" placeholder="Search title, author or ISBN" aria-label="Search">
    <select name="category" aria-label="Category">
      <option value="">All categories</option>
      @foreach ($categories as $c)
        <option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>
      @endforeach
    </select>
    <button class="s-btn">Search</button>
    @if (request('q') || request('category'))
      <a href="{{ route('books.index') }}" class="s-btn s-btn-gray">Clear</a>
    @endif
    @can('create', App\Models\Book::class)
      <a href="{{ route('books.create') }}" class="s-btn">+ Add Book</a>
    @endcan
  </form>

  <div class="s-scroll">
    <table class="s-table">
      <thead>
        <tr><th>Cover</th><th>Title</th><th>Author</th><th>Category</th><th>Available</th><th>Actions</th></tr>
      </thead>
      <tbody>
      @forelse ($books as $book)
        @php $avail = $book->availableCopies(); @endphp
        <tr>
          <td>
            @if ($book->cover_path)
              <img src="{{ route('books.cover', $book) }}" alt="Cover" class="s-cover">
            @endif
          </td>
          <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
          <td>{{ $book->author }}</td>
          <td>{{ $book->category }}</td>
          <td>{{ $avail }} / {{ $book->copies }}</td>
          <td>
            @if ($avail > 0) <a href="{{ route('borrowings.create', ['book' => $book->id]) }}">Borrow</a> @endif
            @can('update', $book) &nbsp;<a href="{{ route('books.edit', $book) }}">Edit</a> @endcan
            @can('delete', $book)
              <form method="POST" action="{{ route('books.destroy', $book) }}" style="display:inline"
                    x-data x-on:submit="if (!confirm('Delete this book?')) $event.preventDefault()">
                @csrf @method('DELETE')
                &nbsp;<button class="s-linkbtn s-red">Delete</button>
              </form>
            @endcan
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="s-muted">No books found.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="s-pager">{{ $books->links() }}</div>
</x-app-layout>
