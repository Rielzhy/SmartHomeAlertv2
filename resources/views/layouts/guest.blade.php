<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#1b3a6b">
<title>@yield('title') - Smart Home Alert</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="guest">
@include('partials.icons')
<main class="auth">
  <a class="logo" href="{{ route('home') }}" style="text-decoration:none"><svg aria-hidden="true"><use href="#i-logo"/></svg>Smart Home Alert</a>
  <div class="card">
    @if (session('status'))<div class="flash" role="status">{{ session('status') }}</div>@endif
    @if ($errors->any())
      <div class="errors" role="alert"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
  </div>
</main>
<script src="{{ asset('js/ui.js') }}"></script>
</body>
</html>
