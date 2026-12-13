<x-app-layout>
  <p class="lf-kicker">borrowings / #{{ $borrowing->id }} / edit</p>
  <h1 class="lf-h1">edit_request</h1>
  <p class="lf-sub">{{ auth()->user()->isAdmin() ? 'Admin: you can change the status too.' : 'You can edit while the request is still pending.' }}</p>

  <div class="lf-win">
    <div class="lf-win-bar"><i></i><i></i><i></i><span>request_{{ $borrowing->id }}.php</span></div>
    <div class="lf-win-body">
      <p class="lf-comment" style="margin:0 0 16px">// book: {{ $borrowing->book->title }}</p>
      <form method="POST" action="{{ route('borrowings.update', $borrowing) }}" class="lf-form">
        @csrf @method('PUT')
        <div>
          <label for="due_date">due-date</label>
          <input id="due_date" type="date" name="due_date" value="{{ old('due_date', $borrowing->due_date->format('Y-m-d')) }}" required>
        </div>
        <div><label for="notes">notes</label><textarea id="notes" name="notes" rows="3" maxlength="500">{{ old('notes', $borrowing->notes) }}</textarea></div>
        @can('admin')
          <div>
            <label for="status">status</label>
            <select id="status" name="status">
              @foreach (['pending', 'borrowed', 'returned', 'cancelled'] as $s)
                <option value="{{ $s }}" @selected(old('status', $borrowing->status) === $s)>{{ $s }}</option>
              @endforeach
            </select>
          </div>
        @endcan
        @if ($errors->any())
          <div class="lf-err">@foreach ($errors->all() as $e) <p>&times; {{ $e }}</p> @endforeach</div>
        @endif
        <div><button class="lf-btn">save</button> <a href="{{ route('borrowings.index') }}" class="lf-btn-ghost">cancel</a></div>
      </form>
    </div>
  </div>
</x-app-layout>
