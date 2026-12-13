<x-app-layout>
  @php
    $h = now()->hour;
    $greet = $h < 5 ? 'Still debugging at this hour,' : ($h < 12 ? 'Good morning,' : ($h < 18 ? 'Good afternoon,' : 'Good evening,'));
    $palette = [['#f2bf4e', '#1a1408'], ['#e2614f', '#fff4e0'], ['#f1e6cf', '#1a1408'], ['#b94a3c', '#fff4e0'], ['#8a6a3b', '#fff4e0']];
  @endphp

  <p class="lf-kicker">{{ $greet }} {{ strtok(auth()->user()->name, ' ') }}.</p>
  <h1 class="lf-h1">browse_the_stacks</h1>
  <p class="lf-sub">{{ $books->total() }} file(s) indexed. Hover a spine, click to open. Press <span class="lf-kbd">/</span> to search.</p>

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
      <a href="{{ route('books.create') }}" class="lf-btn-ghost is-red" data-cmd="Add new book" data-hint="admin">+ new_book</a>
    @endcan
  </form>

  <div x-data="{ view: (function () { try { return localStorage.getItem('lfview') || 'shelf'; } catch (e) { return 'shelf'; } })(),
                 set(v) { this.view = v; try { localStorage.setItem('lfview', v); } catch (e) {} } }">

    <div class="lf-seg" role="group" aria-label="View mode">
      <button type="button" x-on:click="set('shelf')" x-bind:class="{ 'on': view === 'shelf' }">shelf</button>
      <button type="button" x-on:click="set('files')" x-bind:class="{ 'on': view === 'files' }">files</button>
    </div>

    {{-- SHELF VIEW --}}
    <div x-show="view === 'shelf'" x-cloak>
      @if ($books->count())
        <div class="lf-case">
          @foreach ($books->chunk(6) as $row)
            <div class="lf-shelf">
              @foreach ($row as $book)
                @php
                  $hash = abs(crc32($book->title));
                  [$c, $ink] = $palette[$hash % 5];
                  $spineH = 140 + ($hash % 70);
                  $spineW = 44 + (strlen($book->title) % 4) * 7;
                  $avail = $book->availableCopies();
                @endphp
                <a href="{{ route('books.show', $book) }}" class="lf-spine {{ $avail > 0 ? '' : 'out' }}"
                   style="--c:{{ $c }};--ink:{{ $ink }};--h:{{ $spineH }}px;--w:{{ $spineW }}px"
                   aria-label="{{ $book->title }} by {{ $book->author }}">
                  <b>{{ \Illuminate\Support\Str::limit($book->title, 28) }}</b>
                  <span class="tip">
                    <strong>{{ $book->title }}</strong>
                    {{ $book->author }}<br>
                    <em>{{ $book->category }} &middot; {{ $avail > 0 ? $avail.'/'.$book->copies.' on shelf' : 'all checked out' }}</em>
                  </span>
                </a>
              @endforeach
            </div>
            <div class="lf-board"></div>
          @endforeach
        </div>
      @else
        <div class="lf-empty">grep: no matches found.<br>Try fewer flags, or go touch a keyboard.</div>
      @endif
    </div>

    {{-- FILES VIEW --}}
    <div x-show="view === 'files'" x-cloak class="lf-grid">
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
        <div class="lf-empty" style="grid-column:1/-1">grep: no matches found.<br>Try fewer flags, or go touch a keyboard.</div>
      @endforelse
    </div>
  </div>

  <div class="lf-pager">{{ $books->links() }}</div>
</x-app-layout>
