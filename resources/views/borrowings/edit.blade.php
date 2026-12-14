<x-app-layout>
  <h1 class="s-title">Edit Borrowing: {{ $borrowing->book->title }}</h1>
  <div class="s-card" style="max-width:500px">
    <form method="POST" action="{{ route('borrowings.update', $borrowing) }}" class="s-form">
      @csrf @method('PUT')
      <div class="s-field">
        <label for="due_date">Due date</label>
        <input id="due_date" type="date" name="due_date" value="{{ old('due_date', $borrowing->due_date->format('Y-m-d')) }}" required>
      </div>
      <div class="s-field"><label for="notes">Notes</label><textarea id="notes" name="notes" rows="3" maxlength="500">{{ old('notes', $borrowing->notes) }}</textarea></div>
      @can('admin')
        <div class="s-field">
          <label for="status">Status</label>
          <select id="status" name="status">
            @foreach (['pending', 'borrowed', 'returned', 'cancelled'] as $s)
              <option value="{{ $s }}" @selected(old('status', $borrowing->status) === $s)>{{ ucfirst($s) }}</option>
            @endforeach
          </select>
        </div>
      @endcan
      @if ($errors->any())
        <div class="s-error">@foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach</div>
      @endif
      <button class="s-btn">Update</button>
      <a href="{{ route('borrowings.index') }}" class="s-btn s-btn-gray">Cancel</a>
    </form>
  </div>
</x-app-layout>
