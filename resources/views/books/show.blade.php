<x-app-layout>
  @php $avail = $book->availableCopies(); @endphp
  <p class="lf-kicker">books / {{ \Illuminate\Support\Str::slug($book->title, '_') }}</p>
  <h1 class="lf-h1">cat {{ \Illuminate\Support\Str::limit($book->title, 40) }}</h1>
  <p class="lf-sub">&nbsp;</p>

  @if (session('status')) <div class="lf-flash">&#10003; {{ session('status') }}</div> @endif

  <div class="lf-win" style="max-width:760px">
    <div class="lf-win-bar"><i></i><i></i><i></i><span>{{ \Illuminate\Support\Str::slug($book->title, '_') }}.book</span></div>
    <div class="lf-win-body">
      @if ($book->cover_path)
        <img src="{{ route('books.cover', $book) }}" alt="Cover of {{ $book->title }}" class="lf-cover" style="max-height:240px">
      @endif
      <div class="lf-lines">
        <div><em>01</em><span>title</span><b>{{ $book->title }}</b></div>
        <div><em>02</em><span>author</span><b>{{ $book->author }}</b></div>
        <div><em>03</em><span>category</span><b>{{ $book->category }}</b></div>
        <div><em>04</em><span>isbn</span><b>{{ $book->isbn }}</b></div>
        <div><em>05</em><span>copies</span><b>{{ $avail }} / {{ $book->copies }} available</b></div>
      </div>
      @if ($book->description)
        <p class="lf-comment">// {{ $book->description }}</p>
      @endif

      <div class="lf-actions">
        @if ($avail > 0)
          <a href="{{ route('borrowings.create', ['book' => $book->id]) }}" class="lf-btn">Borrow this book</a>
        @else
          <span class="lf-exit out">exit 1 &middot; all copies checked out</span>
        @endif
        <a href="{{ route('books.index') }}" class="lf-link">&larr; back to stacks</a>
        @can('update', $book) <a href="{{ route('books.edit', $book) }}" class="lf-link">edit</a> @endcan
      </div>
    </div>
  </div>
</x-app-layout>
