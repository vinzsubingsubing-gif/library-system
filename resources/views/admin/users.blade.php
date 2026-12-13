<x-app-layout>
  @include('partials.subnav')
  <div class="max-w-4xl mx-auto p-6">
    <h2 class="text-xl font-bold mb-3">All Users (Admin)</h2>
    <table class="w-full border bg-white">
      <thead><tr class="text-left"><th class="p-2">ID</th><th>Name</th><th>Email</th><th>Role</th></tr></thead>
      <tbody>
      @foreach ($users as $u)
        <tr class="border-t"><td class="p-2">{{ $u->id }}</td><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role }}</td></tr>
      @endforeach
      </tbody>
    </table>
    <div class="mt-4">{{ $users->links() }}</div>
  </div>
</x-app-layout>
