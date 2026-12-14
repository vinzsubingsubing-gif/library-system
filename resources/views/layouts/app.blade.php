<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Library System</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="{{ asset('css/simple.css') }}">
</head>
<body class="s-body">
  <nav class="s-nav">
    <a href="{{ route('dashboard') }}" class="s-brand"><span class="s-logo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></span>Library System</a>
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Dashboard</a>
    <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'on' : '' }}">Books</a>
    <a href="{{ route('borrowings.index') }}" class="{{ request()->routeIs('borrowings.*') ? 'on' : '' }}">
      {{ auth()->user()->isAdmin() ? 'All Borrowings' : 'My Borrowings' }}
    </a>
    @can('admin')
      <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.*') ? 'on' : '' }}">Users</a>
    @endcan
    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'on' : '' }}">Profile</a>
    <span class="s-spacer"></span>
    <span class="s-user">
      <span class="s-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
      <span class="nm">{{ auth()->user()->name }}<small>{{ auth()->user()->role }}</small></span>
    </span>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit">Logout</button>
    </form>
  </nav>

  <main class="s-wrap">
    @isset($header)
      <div style="margin-bottom:14px">{{ $header }}</div>
    @endisset
    {{ $slot }}
  </main>

  <footer class="s-foot">Library System &middot; ITM 112 Finals Project</footer>
</body>
</html>
