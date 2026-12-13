<x-app-layout>
  @php
    $h = now()->hour;
    $greet = $h < 5 ? 'Still debugging at this hour,' : ($h < 12 ? 'Good morning,' : ($h < 18 ? 'Good afternoon,' : 'Good evening,'));
  @endphp

  <p class="lf-kicker">{{ $greet }} {{ strtok(auth()->user()->name, ' ') }}.</p>
  <h1 class="lf-h1">browse_the_stacks</h1>
  <p class="lf-sub">{{ $books->total() }} file(s) indexed. The outside world can wait.</p>

  @if (session('status')) <div class="lf-flash">&#10003; {{ session('status') }}</div> @endif

  {{-- SEARCH / FILTER BAR --}}
  <form method="GET" action="{{ route('books.index') }}" class="lf-grep">
    <span class="lf-prompt">$ grep -i</span>
    <input name="q" value="{{ request('q') }}" maxlength="100" placeholder="title, author or isbn" aria-label="Search">
    <span class="lf-prompt">--category</span>
    <select name="category" aria-label="Category">
      <option value="">all</option>
      @foreach ($categories as $c)
        <option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>
      @endforeach
    </select>
    <button class="lf-btn">run</button>
    @if (request('q') || request('category'))
      <a href="{{ route('books.index') }}" class="lf-btn-ghost">clear</a>
    @endif
    @can('create', App\Models\Book::class)
      <a href="{{ route('books.create') }}" class="lf-btn-ghost is-red">+ new_book</a>
    @endcan
  </form>

  <div class="lf-grid">
    @forelse ($books as $book)
      @php $avail = $book->availableCopies(); @endphp
      <article class="lf-file {{ $avail > 0 ? 'ok' : 'out' }}">
        <div class="lf-file-bar"><i></i><i></i><i></i><span>{{ \Illuminate\Support\Str::slug($book->title, '_') }}.book</span></div>
        <div class="lf-file-body">
          @if ($book->cover_path)
            <img src="{{ route('books.cover', $book) }}" alt="Cover of {{ $book->title }}" class="lf-cover">
          @endif
          <h3><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h3>
          <div class="lf-lines">
            <div><em>01</em><span>author</span><b>{{ $book->author }}</b></div>
            <div><em>02</em><span>category</span><b>{{ $book->category }}</b></div>
            <div><em>03</em><span>isbn</span><b>{{ $book->isbn }}</b></div>
          </div>
          <span class="lf-exit {{ $avail > 0 ? 'ok' : 'out' }}">
            {{ $avail > 0 ? 'exit 0' : 'exit 1' }} &middot; {{ $avail }}/{{ $book->copies }} on shelf
          </span>

          <div class="lf-actions">
            @if ($avail > 0)
              <a href="{{ route('borrowings.create', ['book' => $book->id]) }}" class="lf-btn">Borrow</a>
            @endif
            <a href="{{ route('books.show', $book) }}" class="lf-link">open</a>
            @can('update', $book)
              <a href="{{ route('books.edit', $book) }}" class="lf-link">edit</a>
            @endcan
            @can('delete', $book)
              <form method="POST" action="{{ route('books.destroy', $book) }}" class="lf-inline"
                    x-data x-on:submit="if (!confirm('Delete this book?')) $event.preventDefault()">
                @csrf @method('DELETE')
                <button class="lf-link-red">delete</button>
              </form>
            @endcan
          </div>
        </div>
      </article>
    @empty
      <div class="lf-empty" style="grid-column:1/-1">
        grep: no matches found.<br>Try fewer flags, or go touch a keyboard.
      </div>
    @endforelse
  </div>

  <div class="lf-pager">{{ $books->links() }}</div>
</x-app-layout>
