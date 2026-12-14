<x-app-layout>
  @php $avail = $book->availableCopies(); @endphp
  <h1 class="s-title">{{ $book->title }}</h1>

  @if (session('status')) <div class="s-flash">{{ session('status') }}</div> @endif

  <div class="s-card">
    @if ($book->cover_path)
      <img src="{{ route('books.cover', $book) }}" alt="Cover" style="max-height:220px;border-radius:4px;margin-bottom:12px">
    @endif
    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>Category:</strong> {{ $book->category }}</p>
    <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
    <p><strong>Available:</strong> {{ $avail }} / {{ $book->copies }}</p>
    @if ($book->description) <p>{{ $book->description }}</p> @endif

    <p style="margin-top:16px">
      @if ($avail > 0)
        <a href="{{ route('borrowings.create', ['book' => $book->id]) }}" class="s-btn">Borrow</a>
      @else
        <span class="s-muted">All copies are checked out.</span>
      @endif
      @can('update', $book) <a href="{{ route('books.edit', $book) }}" class="s-btn s-btn-gray">Edit</a> @endcan
      <a href="{{ route('books.index') }}" class="s-btn s-btn-gray">Back</a>
    </p>
  </div>
</x-app-layout>
