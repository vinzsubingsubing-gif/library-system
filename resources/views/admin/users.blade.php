<x-app-layout>
  <p class="lf-kicker">admin / access control</p>
  <h1 class="lf-h1">cat /etc/passwd</h1>
  <p class="lf-sub">{{ $users->total() }} registered reader(s). Only admins can see this page.</p>

  <div class="lf-tablewrap">
    <table class="lf-table">
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr></thead>
      <tbody>
      @foreach ($users as $u)
        <tr>
          <td class="lf-id">{{ $u->id }}</td>
          <td>{{ $u->name }}</td>
          <td>{{ $u->email }}</td>
          <td><span class="lf-badge {{ $u->role === 'admin' ? 'b-admin' : 'b-user' }}">{{ $u->role }}</span></td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
  <div class="lf-pager">{{ $users->links() }}</div>
</x-app-layout>
