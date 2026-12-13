<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Hermit Library</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>
<body class="lf-body">
<div class="lf-shell" x-data="{ open: false }" x-bind:class="{ 'is-open': open }">
  <button type="button" class="lf-burger" x-on:click="open = !open" aria-label="Toggle menu">&equiv;</button>

  <aside class="lf-side" x-on:click.outside="open = false">
    <a href="{{ route('books.index') }}" class="lf-brand">hermit<b>.lib</b><i>_</i></a>
    <p class="lf-tag">read more &middot; go out never</p>

    <p class="lf-label">// navigate</p>
    <nav class="lf-nav">
      <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'is-active' : '' }}"><span>~/</span>books</a>
      <a href="{{ route('borrowings.index') }}" class="{{ request()->routeIs('borrowings.*') ? 'is-active' : '' }}">
        <span>~/</span>{{ auth()->user()->isAdmin() ? 'all_borrowings' : 'my_borrowings' }}
      </a>
      @can('admin')
        <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.*') ? 'is-active' : '' }}"><span>~/</span>users</a>
      @endcan
      <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'is-active' : '' }}"><span>~/</span>profile</a>
    </nav>

    <div class="lf-me">
      <strong>{{ auth()->user()->name }}</strong>
      <small>{{ auth()->user()->email }}</small>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="lf-btn-ghost is-red" style="width:100%;justify-content:center">logout &rarr;</button>
      </form>
    </div>
  </aside>

  <main class="lf-main">
    @isset($header)
      <div class="lf-pagehead">{{ $header }}</div>
    @endisset
    {{ $slot }}
  </main>
</div>

<footer class="lf-status">
  <span class="role">&#9679; {{ strtoupper(auth()->user()->role) }}</span>
  <span>branch: main</span>
  <span>session: secure</span>
  <span class="grow"></span>
  <span>hermit mode: ON</span>
</footer>
</body>
</html>
