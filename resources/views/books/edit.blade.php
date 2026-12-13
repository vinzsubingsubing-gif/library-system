<x-app-layout>
  @include('partials.subnav')
  <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data"
        class="max-w-xl mx-auto p-6 space-y-3">
    @csrf @method('PUT')
    <input name="title" value="{{ old('title', $book->title) }}" required maxlength="150" class="border p-2 w-full">
    <input name="author" value="{{ old('author', $book->author) }}" required maxlength="100" class="border p-2 w-full">
    <input name="isbn" value="{{ old('isbn', $book->isbn) }}" required maxlength="20" class="border p-2 w-full">
    <input name="category" value="{{ old('category', $book->category) }}" required maxlength="50" class="border p-2 w-full">
    <textarea name="description" maxlength="2000" class="border p-2 w-full">{{ old('description', $book->description) }}</textarea>
    <input type="number" name="copies" value="{{ old('copies', $book->copies) }}" min="1" max="100" required class="border p-2">
    <p class="text-sm text-gray-500">Palitan ang cover (optional):</p>
    <input type="file" name="cover" accept="image/png,image/jpeg">
    @foreach ($errors->all() as $e) <p class="text-red-600">{{ $e }}</p> @endforeach
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
  </form>
</x-app-layout>
