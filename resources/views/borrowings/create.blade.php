<x-app-layout>
  @include('partials.subnav')
  <form method="POST" action="{{ route('borrowings.store') }}" class="max-w-xl mx-auto p-6 space-y-3">
    @csrf
    <h2 class="text-lg font-bold">Borrow: {{ $book->title }}</h2>
    <input type="hidden" name="book_id" value="{{ $book->id }}">
    <label class="block text-sm">Due date (max 30 days)</label>
    <input type="date" name="due_date" value="{{ old('due_date') }}" required class="border p-2">
    <textarea name="notes" maxlength="500" class="border p-2 w-full" placeholder="Notes (optional)">{{ old('notes') }}</textarea>
    @foreach ($errors->all() as $e) <p class="text-red-600">{{ $e }}</p> @endforeach
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Submit request</button>
  </form>
</x-app-layout>
