<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Hermit Library</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="{{ asset('css/library.css') }}">
  <link rel="stylesheet" href="{{ asset('css/hermit-fx.css') }}">
  <script src="{{ asset('js/hermit.js') }}" defer></script>
</head>
<body class="lf-body">
<div class="lf-scene lf-auth">
  <i class="lf-orb y"></i><i class="lf-orb r"></i><div class="lf-scan"></div>

  <section class="lf-hero2">
    <a href="{{ url('/') }}" class="lf-brand">hermit<b>.lib</b><i>_</i></a>
    <h1 class="lf-mega">HERMIT<br>LIBRARY<small>BORROW &middot; READ &middot; NEVER GO OUTSIDE</small></h1>

    <div class="lf-win lf-termwin" aria-hidden="true">
      <div class="lf-win-bar"><i></i><i></i><i></i><span>reader@hermit: ~</span></div>
      <div class="lf-term2">
        <span class="lf-type" style="--n:8;--d:.4s"><b class="y">$</b> whoami</span>
        <span class="lf-type c" style="--n:6;--d:1.3s;--s:.4s">reader</span>
        <span class="lf-type" style="--n:14;--d:1.9s"><b class="y">$</b> ls ~/outside</span>
        <span class="lf-type r" style="--n:56;--d:2.9s;--s:1.6s">ls: cannot access '~/outside': No such file or directory</span>
        <span class="lf-type" style="--n:15;--d:4.7s"><b class="y">$</b> cat motto.txt</span>
        <span class="lf-type c" style="--n:40;--d:5.7s;--s:1.1s">Borrow books. Ship code. Avoid sunlight.</span>
        <span class="lf-type" style="--n:24;--d:7s;--s:1.2s"><b class="y">$</b> ./login --authenticate</span>
      </div>
    </div>

    <div class="lf-chips" aria-hidden="true">
      <span class="lf-chip">outside: <b>404</b></span>
      <span class="lf-chip">coffee: <b>critical</b></span>
      <span class="lf-chip">meetings: <b>0</b></span>
      <span class="lf-chip">uptime: <b>&infin;</b></span>
    </div>
  </section>

  <section class="lf-authcard2">
    <div class="lf-gborder">
      <div class="lf-gcard">
        <div class="lf-win-bar"><i></i><i></i><i></i><span>auth.sh</span></div>
        <div class="lf-gbody">
          <p class="lf-kicker">// authenticate to continue</p>
          {{ $slot }}
        </div>
      </div>
    </div>
  </section>

  <div class="lf-marquee" aria-hidden="true">
    <div class="track">
      @for ($i = 0; $i < 2; $i++)
        <b>//</b> NO SUNLIGHT DETECTED <b>//</b> 0 MEETINGS SCHEDULED <b>//</b> 1,024 BOOKS, 0 PEOPLE <b>//</b> COFFEE LEVEL: CRITICAL <b>//</b> ALL SYSTEMS SECURE <b>//</b>&nbsp;
      @endfor
    </div>
  </div>
</div>
</body>
</html>
