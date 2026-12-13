<x-app-layout>
  <p class="lf-kicker">books / new</p>
  <h1 class="lf-h1">add_book</h1>
  <p class="lf-sub">Admin only. Every shelf starts with one commit.</p>

  <div class="lf-win">
    <div class="lf-win-bar"><i></i><i></i><i></i><span>new_book.php</span></div>
    <div class="lf-win-body">
      <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data" class="lf-form">
        @csrf
        <div><label for="title">title</label><input id="title" name="title" value="{{ old('title') }}" required maxlength="150"></div>
        <div class="row">
          <div><label for="author">author</label><input id="author" name="author" value="{{ old('author') }}" required maxlength="100"></div>
          <div><label for="isbn">isbn</label><input id="isbn" name="isbn" value="{{ old('isbn') }}" required maxlength="20"></div>
        </div>
        <div class="row">
          <div><label for="category">category</label><input id="category" name="category" value="{{ old('category') }}" required maxlength="50"></div>
          <div><label for="copies">copies</label><input id="copies" type="number" name="copies" value="{{ old('copies', 1) }}" min="1" max="100" required></div>
        </div>
        <div><label for="description">description</label><textarea id="description" name="description" rows="4" maxlength="2000">{{ old('description') }}</textarea></div>
        <div>
          <label for="cover">cover</label>
          <input id="cover" type="file" name="cover" accept="image/png,image/jpeg">
          <p class="lf-hint">JPG or PNG, max 2MB.</p>
        </div>
        @if ($errors->any())
          <div class="lf-err">@foreach ($errors->all() as $e) <p>&times; {{ $e }}</p> @endforeach</div>
        @endif
        <div><button class="lf-btn">git commit</button> <a href="{{ route('books.index') }}" class="lf-btn-ghost">cancel</a></div>
      </form>
    </div>
  </div>
</x-app-layout>
