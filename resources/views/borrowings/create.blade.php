<x-app-layout>
  <h1 class="s-title">Borrow: {{ $book->title }}</h1>
  <div class="s-card" style="max-width:500px">
    <p class="s-muted">Author: {{ $book->author }}</p>
    <form method="POST" action="{{ route('borrowings.store') }}" class="s-form">
      @csrf
      <input type="hidden" name="book_id" value="{{ $book->id }}">
      <div class="s-field">
        <label for="due_date">Due date (max 30 days)</label>
        <input id="due_date" type="date" name="due_date" value="{{ old('due_date') }}" required
               min="{{ now()->addDay()->format('Y-m-d') }}" max="{{ now()->addDays(30)->format('Y-m-d') }}">
      </div>
      <div class="s-field"><label for="notes">Notes (optional)</label><textarea id="notes" name="notes" rows="3" maxlength="500">{{ old('notes') }}</textarea></div>
      @if ($errors->any())
        <div class="s-error">@foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach</div>
      @endif
      <button class="s-btn">Submit request</button>
      <a href="{{ route('books.index') }}" class="s-btn s-btn-gray">Cancel</a>
    </form>
  </div>
</x-app-layout>
