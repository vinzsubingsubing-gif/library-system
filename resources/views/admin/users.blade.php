<x-app-layout>
  <h1 class="s-title">Users</h1>
  <div class="s-scroll">
    <table class="s-table">
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr></thead>
      <tbody>
      @foreach ($users as $u)
        <tr>
          <td>{{ $u->id }}</td>
          <td>{{ $u->name }}</td>
          <td>{{ $u->email }}</td>
          <td><span class="s-badge {{ $u->role === 'admin' ? 'admin' : '' }}">{{ $u->role }}</span></td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
  <div class="s-pager">{{ $users->links() }}</div>
</x-app-layout>
