<x-app-layout>
  <p class="lf-kicker">{{ auth()->user()->isAdmin() ? 'admin / every checkout in the system' : 'your reading history' }}</p>
  <h1 class="lf-h1">{{ auth()->user()->isAdmin() ? 'git_log --all' : 'git_log --mine' }}</h1>
  <p class="lf-sub">{{ $borrowings->total() }} record(s). Return books on time, or the red badge finds you.</p>

  @if (session('status')) <div class="lf-flash">&#10003; {{ session('status') }}</div> @endif

  <form method="GET" action="{{ route('borrowings.index') }}" class="lf-grep">
    <span class="lf-prompt">$ grep -i</span>
    <input name="q" value="{{ request('q') }}" maxlength="100" placeholder="book title" aria-label="Search by book title">
    <span class="lf-prompt">--status</span>
    <select name="status" aria-label="Status">
      <option value="">all</option>
      @foreach (['pending', 'borrowed', 'returned', 'cancelled'] as $s)
        <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
      @endforeach
    </select>
    <button class="lf-btn">run</button>
    @if (request('q') || request('status')) <a href="{{ route('borrowings.index') }}" class="lf-btn-ghost">clear</a> @endif
    <a href="{{ route('books.index') }}" class="lf-btn-ghost is-red">+ find a book</a>
  </form>

  <div class="lf-tablewrap">
    <table class="lf-table">
      <thead>
        <tr>
          <th>#</th><th>Book</th>
          @can('admin') <th>Borrower</th> @endcan
          <th>Status</th><th>Due</th><th>Notes</th><th></th>
        </tr>
      </thead>
      <tbody>
      @forelse ($borrowings as $b)
        <tr>
          <td class="lf-id">#{{ $b->id }}</td>
          <td>{{ $b->book->title }}</td>
          @can('admin') <td>{{ $b->user->name }}</td> @endcan
          <td><span class="lf-badge b-{{ $b->status }}">{{ $b->status }}</span></td>
          <td>
            {{ $b->due_date->format('Y-m-d') }}
            @if ($b->status === 'borrowed' && $b->due_date->isPast())
              <br><span class="lf-late">overdue</span>
            @endif
          </td>
          <td>{{ $b->notes }}</td>
          <td style="white-space:nowrap">
            @can('update', $b) <a href="{{ route('borrowings.edit', $b) }}" class="lf-link">edit</a> @endcan
            @can('delete', $b)
              <form method="POST" action="{{ route('borrowings.destroy', $b) }}" class="lf-inline"
                    x-data x-on:submit="if (!confirm('Remove this record?')) $event.preventDefault()">
                @csrf @method('DELETE')
                <button class="lf-link-red" style="margin-left:10px">delete</button>
              </form>
            @endcan
          </td>
        </tr>
      @empty
        <tr><td colspan="7"><div class="lf-empty" style="border:0">git log: nothing here yet.<br>Go borrow something.</div></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="lf-pager">{{ $borrowings->links() }}</div>
</x-app-layout>
