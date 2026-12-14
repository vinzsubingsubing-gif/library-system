<x-app-layout>
  <h1 class="s-title">Edit Book</h1>
  <div class="s-card" style="max-width:600px">
    <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data" class="s-form">
      @csrf @method('PUT')
      <div class="s-field"><label for="title">Title</label><input id="title" name="title" value="{{ old('title', $book->title) }}" required maxlength="150"></div>
      <div class="s-field"><label for="author">Author</label><input id="author" name="author" value="{{ old('author', $book->author) }}" required maxlength="100"></div>
      <div class="s-field"><label for="isbn">ISBN</label><input id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required maxlength="20"></div>
      <div class="s-field"><label for="category">Category</label><input id="category" name="category" value="{{ old('category', $book->category) }}" required maxlength="50"></div>
      <div class="s-field"><label for="copies">Copies</label><input id="copies" type="number" name="copies" value="{{ old('copies', $book->copies) }}" min="1" max="100" required></div>
      <div class="s-field"><label for="description">Description</label><textarea id="description" name="description" rows="3" maxlength="2000">{{ old('description', $book->description) }}</textarea></div>
      <div class="s-field"><label for="cover">Replace cover (optional)</label><input id="cover" type="file" name="cover" accept="image/png,image/jpeg"></div>
      @if ($errors->any())
        <div class="s-error">@foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach</div>
      @endif
      <button class="s-btn">Update</button>
      <a href="{{ route('books.show', $book) }}" class="s-btn s-btn-gray">Cancel</a>
    </form>
  </div>
</x-app-layout>
