<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $code }} &middot; Hermit Library</title>
  <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>
<body class="lf-body lf-err-page">
  <main class="lf-win lf-errwin">
    <div class="lf-win-bar"><i></i><i></i><i></i><span>error_{{ $code }}.log</span></div>
    <div class="lf-win-body">
      <p class="lf-errcode">{{ $code }}</p>
      <p class="lf-errtitle">{{ $title }}</p>
      <p class="lf-comment">{{ $hint }}</p>
      <div class="lf-actions">
        <a href="{{ url('/') }}" class="lf-btn">cd ~/home</a>
      </div>
    </div>
  </main>
</body>
</html>
