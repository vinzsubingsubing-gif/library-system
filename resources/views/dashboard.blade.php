<x-app-layout>
  <div class="s-head">
    <div>
      <h1 class="s-title">Dashboard</h1>
      <p class="s-sub">Welcome back, {{ auth()->user()->name }}. Here is what is happening in the library.</p>
    </div>
    <div class="s-quick" style="margin:0">
      <a href="{{ route('books.index') }}" class="s-btn">Browse books</a>
      @can('admin')
        <a href="{{ route('borrowings.index', ['status' => 'pending']) }}" class="s-btn s-btn-gray">Review pending</a>
        <a href="{{ route('books.create') }}" class="s-btn s-btn-gray">+ Add book</a>
      @else
        <a href="{{ route('borrowings.index') }}" class="s-btn s-btn-gray">My borrowings</a>
      @endcan
    </div>
  </div>

  <div class="s-grid">
    <div class="s-card s-stat c-blue">
      <span class="s-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></span>
      <div><strong>{{ $stats['titles'] }}</strong><span class="l">Book titles</span></div>
    </div>
    <div class="s-card s-stat c-green">
      <span class="s-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg></span>
      <div><strong>{{ $stats['onShelf'] }}</strong><span class="l">Copies available</span></div>
    </div>
    @can('admin')
      <div class="s-card s-stat c-amber">
        <span class="s-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
        <div><strong>{{ $stats['pending'] }}</strong><span class="l">Pending requests</span></div>
      </div>
      <div class="s-card s-stat c-purple">
        <span class="s-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
        <div><strong>{{ $stats['readers'] }}</strong><span class="l">Registered users</span></div>
      </div>
    @else
      <div class="s-card s-stat c-amber">
        <span class="s-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg></span>
        <div><strong>{{ $stats['active'] }}</strong><span class="l">My active requests</span></div>
      </div>
    @endcan
    <div class="s-card s-stat c-red">
      <span class="s-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
      <div><strong>{{ $stats['overdue'] }}</strong><span class="l">Overdue</span></div>
    </div>
  </div>

  <h2 class="s-section">Recent borrowings</h2>
  <div class="s-scroll">
    <table class="s-table">
      <thead><tr><th>Book</th>@can('admin')<th>Borrower</th>@endcan<th>Status</th><th>Due date</th></tr></thead>
      <tbody>
      @forelse ($recent as $b)
        <tr>
          <td>{{ $b->book->title }}</td>
          @can('admin') <td>{{ $b->user->name }}</td> @endcan
          <td><span class="s-badge {{ $b->status }}">{{ $b->status }}</span></td>
          <td>{{ $b->due_date->format('M d, Y') }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="s-empty">No records yet.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</x-app-layout>
