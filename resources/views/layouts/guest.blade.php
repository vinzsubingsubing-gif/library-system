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
<div class="lf-auth">
  <section class="lf-hero">
    <a href="{{ url('/') }}" class="lf-brand">hermit<b>.lib</b><i>_</i></a>
<pre class="lf-term" aria-hidden="true"><span class="y">$</span> whoami
reader
<span class="y">$</span> ls ~/outside
<span class="r">ls: cannot access '~/outside': No such file or directory</span>
<span class="y">$</span> cat tagline.txt
Borrow books. Ship code. Avoid sunlight.
<span class="y">$</span> ./login<span class="lf-cursor"></span></pre>
    <p>Hermit Library &mdash; a quiet corner of the internet for people who read documentation for fun.</p>
  </section>

  <section class="lf-authcard">
    <div>{{ $slot }}</div>
  </section>
</div>
</body>
</html>
