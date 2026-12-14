<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $code }} - Library System</title>
  <link rel="stylesheet" href="{{ asset('css/simple.css') }}">
</head>
<body class="s-body">
  <div class="s-guest">
    <div class="s-card s-center">
      <p class="s-errcode">{{ $code }}</p>
      <h1 class="s-title" style="font-size:1.2rem">{{ $title }}</h1>
      <p class="s-muted">{{ $hint }}</p>
      <a href="{{ url('/') }}" class="s-btn">Back to home</a>
    </div>
  </div>
</body>
</html>
