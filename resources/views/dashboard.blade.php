<x-app-layout>
  @php
    $first = strtok(auth()->user()->name, ' ');
    $max = max(1, (int) $categories->max('n'));
  @endphp

  <section class="lf-banner">
    <p class="lf-kicker">{{ now()->format('l, d M Y') }} &middot; uptime: infinite</p>
    <h1 class="lf-mega2">Welcome back, <span>{{ $first }}</span>.</h1>
    <p class="lf-sub" style="margin:0">Days since last time outside: <b style="color:var(--yellow)">&infin;</b>. Your next chapter is already waiting.</p>
    <div class="lf-actions">
      <a href="{{ route('books.index') }}" class="lf-btn" data-cmd="Browse the stacks" data-hint="shelf view">Browse the stacks</a>
      <a href="{{ route('borrowings.index') }}" class="lf-btn-ghost">{{ auth()->user()->isAdmin() ? 'All borrowings' : 'My borrowings' }}</a>
      @can('admin')
        <a href="{{ route('borrowings.index', ['status' => 'pending']) }}" class="lf-btn-ghost is-red" data-cmd="Review pending requests" data-hint="admin">Review pending</a>
        <a href="{{ route('books.create') }}" class="lf-btn-ghost" data-cmd="Add new book" data-hint="admin">+ new_book</a>
      @endcan
    </div>
  </section>

  <div class="lf-stats">
    <div class="lf-stat"><div class="num" data-count="{{ $stats['titles'] }}">{{ $stats['titles'] }}</div><div class="lbl">titles indexed</div></div>
    <div class="lf-stat"><div class="num" data-count="{{ $stats['onShelf'] }}">{{ $stats['onShelf'] }}</div><div class="lbl">copies on shelf</div></div>
    @can('admin')
      <div class="lf-stat red"><div class="num" data-count="{{ $stats['pending'] }}">{{ $stats['pending'] }}</div><div class="lbl">awaiting approval</div></div>
      <div class="lf-stat"><div class="num" data-count="{{ $stats['readers'] }}">{{ $stats['readers'] }}</div><div class="lbl">registered readers</div></div>
    @else
      <div class="lf-stat"><div class="num" data-count="{{ $stats['active'] }}">{{ $stats['active'] }}</div><div class="lbl">my active requests</div></div>
    @endcan
    <div class="lf-stat red"><div class="num" data-count="{{ $stats['overdue'] }}">{{ $stats['overdue'] }}</div><div class="lbl">{{ auth()->user()->isAdmin() ? 'overdue (all)' : 'my overdue' }}</div></div>
  </div>

  <div class="lf-two">
    <section class="lf-panel">
      <h2>git log --oneline {{ auth()->user()->isAdmin() ? '--all' : '--mine' }}</h2>
      <ul class="lf-log">
        @forelse ($recent as $b)
          <li>
            <span class="dot s-{{ $b->status }}"></span>
            <span class="t">
              <span class="lf-id">#{{ $b->id }}</span>
              {{ $b->book->title }}
              @can('admin') <span style="color:var(--muted)">&middot; {{ $b->user->name }}</span> @endcan
            </span>
            <span class="lf-badge b-{{ $b->status }}">{{ $b->status }}</span>
            <small>{{ $b->created_at->diffForHumans() }}</small>
          </li>
        @empty
          <li><span class="t" style="color:var(--muted)">nothing here yet. go borrow something.</span></li>
        @endforelse
      </ul>
    </section>

    <section class="lf-panel">
      <h2>top categories</h2>
      <div class="in">
        @forelse ($categories as $c)
          <div class="lf-bar">
            <span>{{ $c->category }}</span>
            <div class="tr"><i style="--w:{{ round($c->n / $max * 100) }}%"></i></div>
            <em>{{ $c->n }}</em>
          </div>
        @empty
          <p class="lf-hint">No books yet.</p>
        @endforelse
      </div>
    </section>
  </div>
</x-app-layout>
