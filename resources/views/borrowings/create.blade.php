<x-app-layout>
  <p class="lf-kicker">borrowings / new</p>
  <h1 class="lf-h1">checkout</h1>
  <p class="lf-sub">Pick a due date (max 30 days) and wait for the librarian to approve.</p>

  <div class="lf-win">
    <div class="lf-win-bar"><i></i><i></i><i></i><span>checkout_request.php</span></div>
    <div class="lf-win-body">
      <p class="lf-comment" style="margin:0 0 16px">// book: {{ $book->title }} &mdash; {{ $book->author }}</p>
      <form method="POST" action="{{ route('borrowings.store') }}" class="lf-form">
        @csrf
        <input type="hidden" name="book_id" value="{{ $book->id }}">
        <div>
          <label for="due_date">due-date</label>
          <input id="due_date" type="date" name="due_date" value="{{ old('due_date') }}" required
                 min="{{ now()->addDay()->format('Y-m-d') }}" max="{{ now()->addDays(30)->format('Y-m-d') }}">
        </div>
        <div><label for="notes">notes</label><textarea id="notes" name="notes" rows="3" maxlength="500" placeholder="optional">{{ old('notes') }}</textarea></div>
        @if ($errors->any())
          <div class="lf-err">@foreach ($errors->all() as $e) <p>&times; {{ $e }}</p> @endforeach</div>
        @endif
        <div><button class="lf-btn">submit request</button> <a href="{{ route('books.index') }}" class="lf-btn-ghost">cancel</a></div>
      </form>
    </div>
  </div>
</x-app-layout>
