<x-app-layout>
  <div class="s-head">
    <div>
      <h1 class="s-title">{{ auth()->user()->isAdmin() ? 'All Borrowings' : 'My Borrowings' }}</h1>
      <p class="s-sub">{{ $borrowings->total() }} record(s)</p>
    </div>
    <a href="{{ route('books.index') }}" class="s-btn">Find a book</a>
  </div>

  @if (session('status')) <div class="s-flash">{{ session('status') }}</div> @endif

  <form method="GET" action="{{ route('borrowings.index') }}" class="s-bar">
    <input name="q" value="{{ request('q') }}" maxlength="100" placeholder="Search by book title" aria-label="Search">
    <select name="status" aria-label="Status">
      <option value="">All status</option>
      @foreach (['pending', 'borrowed', 'returned', 'cancelled'] as $s)
        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
      @endforeach
    </select>
    <button class="s-btn">Filter</button>
    @if (request('q') || request('status')) <a href="{{ route('borrowings.index') }}" class="s-btn s-btn-gray">Clear</a> @endif
  </form>

  <div class="s-scroll">
    <table class="s-table">
      <thead>
        <tr><th>Book</th>@can('admin')<th>Borrower</th>@endcan<th>Status</th><th>Due date</th><th>Notes</th><th>Actions</th></tr>
      </thead>
      <tbody>
      @forelse ($borrowings as $b)
        <tr>
          <td>{{ $b->book->title }}</td>
          @can('admin') <td>{{ $b->user->name }}</td> @endcan
          <td><span class="s-badge {{ $b->status }}">{{ $b->status }}</span></td>
          <td>{{ $b->due_date->format('M d, Y') }}</td>
          <td>{{ $b->notes }}</td>
          <td class="s-actions">
            @can('update', $b) <a href="{{ route('borrowings.edit', $b) }}">Edit</a> @endcan
            @can('delete', $b)
              <form method="POST" action="{{ route('borrowings.destroy', $b) }}" style="display:inline"
                    x-data x-on:submit="if (!confirm('Remove this record?')) $event.preventDefault()">
                @csrf @method('DELETE')
                <button class="s-linkbtn s-red">Delete</button>
              </form>
            @endcan
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="s-empty">No records.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="s-pager">{{ $borrowings->links() }}</div>
</x-app-layout>
