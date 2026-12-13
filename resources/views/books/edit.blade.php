<x-app-layout>
  <p class="lf-kicker">books / {{ \Illuminate\Support\Str::slug($book->title, '_') }} / edit</p>
  <h1 class="lf-h1">edit_book</h1>
  <p class="lf-sub">Admin only. Amend carefully.</p>

  <div class="lf-win">
    <div class="lf-win-bar"><i></i><i></i><i></i><span>{{ \Illuminate\Support\Str::slug($book->title, '_') }}.book</span></div>
    <div class="lf-win-body">
      <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data" class="lf-form">
        @csrf @method('PUT')
        <div><label for="title">title</label><input id="title" name="title" value="{{ old('title', $book->title) }}" required maxlength="150"></div>
        <div class="row">
          <div><label for="author">author</label><input id="author" name="author" value="{{ old('author', $book->author) }}" required maxlength="100"></div>
          <div><label for="isbn">isbn</label><input id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required maxlength="20"></div>
        </div>
        <div class="row">
          <div><label for="category">category</label><input id="category" name="category" value="{{ old('category', $book->category) }}" required maxlength="50"></div>
          <div><label for="copies">copies</label><input id="copies" type="number" name="copies" value="{{ old('copies', $book->copies) }}" min="1" max="100" required></div>
        </div>
        <div><label for="description">description</label><textarea id="description" name="description" rows="4" maxlength="2000">{{ old('description', $book->description) }}</textarea></div>
        <div>
          <label for="cover">replace-cover</label>
          <input id="cover" type="file" name="cover" accept="image/png,image/jpeg">
          <p class="lf-hint">Optional. JPG or PNG, max 2MB.</p>
        </div>
        @if ($errors->any())
          <div class="lf-err">@foreach ($errors->all() as $e) <p>&times; {{ $e }}</p> @endforeach</div>
        @endif
        <div><button class="lf-btn">git commit --amend</button> <a href="{{ route('books.show', $book) }}" class="lf-btn-ghost">cancel</a></div>
      </form>
    </div>
  </div>
</x-app-layout>
