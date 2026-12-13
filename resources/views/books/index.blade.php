<x-app-layout>
  @include('partials.subnav')
  <div class="max-w-5xl mx-auto p-6">
    @if (session('status')) <p class="mb-3 text-green-700">{{ session('status') }}</p> @endif

    {{-- SEARCH / FILTER BAR --}}
    <form method="GET" action="{{ route('books.index') }}" class="flex flex-wrap gap-2 mb-4">
      <input name="q" value="{{ request('q') }}" maxlength="100" placeholder="Search title, author, ISBN..." class="border rounded p-2">
      <select name="category" class="border rounded p-2">
        <option value="">All categories</option>
        @foreach ($categories as $c)
          <option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>
        @endforeach
      </select>
      <button class="bg-blue-600 text-white px-4 rounded">Search</button>
      @can('create', App\Models\Book::class)
        <a href="{{ route('books.create') }}" class="px-4 py-2 bg-green-600 text-white rounded">+ Add Book</a>
      @endcan
    </form>

    <div class="grid md:grid-cols-3 gap-4">
      @forelse ($books as $book)
        <div class="border rounded p-4 bg-white">
          @if ($book->cover_path)
            <img src="{{ route('books.cover', $book) }}" alt="cover" class="h-32 mb-2">
          @endif
          <h3 class="font-bold"><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h3>
          <p class="text-sm">{{ $book->author }} · {{ $book->category }}</p>
          <p class="text-sm text-gray-500">Available: {{ $book->availableCopies() }} / {{ $book->copies }}</p>

          @if ($book->availableCopies() > 0)
            <a href="{{ route('borrowings.create', ['book' => $book->id]) }}" class="text-blue-600">Borrow</a>
          @endif

          @can('update', $book)
            <a href="{{ route('books.edit', $book) }}" class="text-blue-600 ml-2">Edit</a>
          @endcan
          @can('delete', $book)
            <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline"
                  onsubmit="return confirm('Delete this book?')">
              @csrf @method('DELETE')
              <button class="text-red-600 ml-2">Delete</button>
            </form>
          @endcan
        </div>
      @empty
        <p>No books found.</p>
      @endforelse
    </div>

    <div class="mt-4">{{ $books->links() }}</div>
  </div>
</x-app-layout>
