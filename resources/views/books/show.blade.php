<x-app-layout>
  @include('partials.subnav')
  <div class="max-w-3xl mx-auto p-6 bg-white mt-4 rounded">
    @if (session('status')) <p class="text-green-700">{{ session('status') }}</p> @endif
    <h2 class="text-xl font-bold">{{ $book->title }}</h2>
    <p class="text-sm text-gray-600">{{ $book->author }} · {{ $book->category }} · ISBN {{ $book->isbn }}</p>
    <p class="my-3">{{ $book->description }}</p>
    <p class="text-sm text-gray-500">Available: {{ $book->availableCopies() }} / {{ $book->copies }}</p>
    @if ($book->cover_path)
      <img src="{{ route('books.cover', $book) }}" alt="cover" class="max-h-64 mt-3">
    @endif
    @if ($book->availableCopies() > 0)
      <a href="{{ route('borrowings.create', ['book' => $book->id]) }}" class="inline-block mt-3 px-4 py-2 bg-blue-600 text-white rounded">Borrow</a>
    @endif
    <a href="{{ route('books.index') }}" class="block mt-4 text-blue-600">&larr; Back</a>
  </div>
</x-app-layout>
