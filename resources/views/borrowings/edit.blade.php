<x-app-layout>
  @include('partials.subnav')
  <form method="POST" action="{{ route('borrowings.update', $borrowing) }}" class="max-w-xl mx-auto p-6 space-y-3">
    @csrf @method('PUT')
    <h2 class="text-lg font-bold">Edit: {{ $borrowing->book->title }}</h2>
    <input type="date" name="due_date" value="{{ old('due_date', $borrowing->due_date->format('Y-m-d')) }}" required class="border p-2">
    <textarea name="notes" maxlength="500" class="border p-2 w-full">{{ old('notes', $borrowing->notes) }}</textarea>
    @can('admin')
      <select name="status" class="border p-2">
        @foreach (['pending', 'borrowed', 'returned', 'cancelled'] as $s)
          <option value="{{ $s }}" @selected(old('status', $borrowing->status) === $s)>{{ ucfirst($s) }}</option>
        @endforeach
      </select>
    @endcan
    @foreach ($errors->all() as $e) <p class="text-red-600">{{ $e }}</p> @endforeach
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
  </form>
</x-app-layout>
