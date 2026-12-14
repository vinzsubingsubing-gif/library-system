<x-app-layout>
  <h1 class="s-title">Dashboard</h1>
  <p class="s-muted">Welcome, {{ auth()->user()->name }}.</p>

  <div class="s-grid">
    <div class="s-card s-stat"><strong>{{ $stats['titles'] }}</strong><span class="s-muted">Book titles</span></div>
    <div class="s-card s-stat"><strong>{{ $stats['onShelf'] }}</strong><span class="s-muted">Copies available</span></div>
    @can('admin')
      <div class="s-card s-stat"><strong>{{ $stats['pending'] }}</strong><span class="s-muted">Pending requests</span></div>
      <div class="s-card s-stat"><strong>{{ $stats['readers'] }}</strong><span class="s-muted">Registered users</span></div>
    @else
      <div class="s-card s-stat"><strong>{{ $stats['active'] }}</strong><span class="s-muted">My active requests</span></div>
    @endcan
    <div class="s-card s-stat"><strong>{{ $stats['overdue'] }}</strong><span class="s-muted">Overdue</span></div>
  </div>

  <h2 style="font-weight:600;margin:0 0 8px">Recent borrowings</h2>
  <div class="s-scroll">
    <table class="s-table">
      <thead><tr><th>Book</th>@can('admin')<th>Borrower</th>@endcan<th>Status</th><th>Due date</th></tr></thead>
      <tbody>
      @forelse ($recent as $b)
        <tr>
          <td>{{ $b->book->title }}</td>
          @can('admin') <td>{{ $b->user->name }}</td> @endcan
          <td><span class="s-badge {{ $b->status }}">{{ $b->status }}</span></td>
          <td>{{ $b->due_date->format('Y-m-d') }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="s-muted">No records yet.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</x-app-layout>
