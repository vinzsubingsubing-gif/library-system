<x-app-layout>
  @include('partials.subnav')
  <div class="max-w-5xl mx-auto p-6">
    @if (session('status')) <p class="mb-3 text-green-700">{{ session('status') }}</p> @endif

    <form method="GET" action="{{ route('borrowings.index') }}" class="flex gap-2 mb-4">
      <input name="q" value="{{ request('q') }}" maxlength="100" placeholder="Search by book title..." class="border rounded p-2">
      <select name="status" class="border rounded p-2">
        <option value="">All status</option>
        @foreach (['pending', 'borrowed', 'returned', 'cancelled'] as $s)
          <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
      </select>
      <button class="bg-blue-600 text-white px-4 rounded">Filter</button>
    </form>

    <table class="w-full border bg-white">
      <thead>
        <tr class="text-left">
          <th class="p-2">Book</th>
          @can('admin') <th>Borrower</th> @endcan
          <th>Status</th><th>Due</th><th>Notes</th><th></th>
        </tr>
      </thead>
      <tbody>
      @forelse ($borrowings as $b)
        <tr class="border-t">
          <td class="p-2">{{ $b->book->title }}</td>
          @can('admin') <td>{{ $b->user->name }}</td> @endcan
          <td>{{ $b->status }}</td>
          <td>{{ $b->due_date->format('Y-m-d') }}</td>
          <td>{{ $b->notes }}</td>
          <td>
            @can('update', $b)
              <a href="{{ route('borrowings.edit', $b) }}" class="text-blue-600">Edit</a>
            @endcan
            @can('delete', $b)
              <form method="POST" action="{{ route('borrowings.destroy', $b) }}" class="inline"
                    onsubmit="return confirm('Remove this record?')">
                @csrf @method('DELETE')
                <button class="text-red-600 ml-2">Delete</button>
              </form>
            @endcan
          </td>
        </tr>
      @empty
        <tr><td class="p-2" colspan="6">No records.</td></tr>
      @endforelse
      </tbody>
    </table>
    <div class="mt-4">{{ $borrowings->links() }}</div>
  </div>
</x-app-layout>
