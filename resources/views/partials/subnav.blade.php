<div class="max-w-5xl mx-auto px-6 pt-4 flex gap-4 text-sm">
  <a href="{{ route('books.index') }}" class="text-blue-600 underline">Books</a>
  <a href="{{ route('borrowings.index') }}" class="text-blue-600 underline">
    {{ auth()->user()->isAdmin() ? 'All Borrowings' : 'My Borrowings' }}
  </a>
  @can('admin')
    <a href="{{ route('admin.users') }}" class="text-blue-600 underline">Users</a>
  @endcan
  <a href="{{ route('profile.edit') }}" class="text-blue-600 underline">Profile</a>
</div>
