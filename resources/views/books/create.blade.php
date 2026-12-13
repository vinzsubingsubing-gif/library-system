<x-app-layout>
  @include('partials.subnav')
  <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data"
        class="max-w-xl mx-auto p-6 space-y-3">
    @csrf
    <input name="title" value="{{ old('title') }}" required maxlength="150" class="border p-2 w-full" placeholder="Title">
    <input name="author" value="{{ old('author') }}" required maxlength="100" class="border p-2 w-full" placeholder="Author">
    <input name="isbn" value="{{ old('isbn') }}" required maxlength="20" class="border p-2 w-full" placeholder="ISBN">
    <input name="category" value="{{ old('category') }}" required maxlength="50" class="border p-2 w-full" placeholder="Category">
    <textarea name="description" maxlength="2000" class="border p-2 w-full" placeholder="Description">{{ old('description') }}</textarea>
    <input type="number" name="copies" value="{{ old('copies', 1) }}" min="1" max="100" required class="border p-2">
    <p class="text-sm text-gray-500">Cover image (JPG/PNG, max 2MB):</p>
    <input type="file" name="cover" accept="image/png,image/jpeg">
    @foreach ($errors->all() as $e) <p class="text-red-600">{{ $e }}</p> @endforeach
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
  </form>
</x-app-layout>
