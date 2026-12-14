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
  <div class="s-guest">
    <h1 class="s-title">Library System</h1>
    <div class="s-card">
      {{ $slot }}
    </div>
  </div>
</body>
</html>
