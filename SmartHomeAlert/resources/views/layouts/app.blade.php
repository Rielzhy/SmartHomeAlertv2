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
@php
  $nav = [
    ['dashboard', 'home', 'Beranda', ['dashboard', 'history', 'devices.*', 'contacts.*']],
    ['monitoring', 'pulse', 'Pemantauan', ['monitoring']],
    ['alerts', 'bell', 'Peringatan', ['alerts']],
    ['settings', 'gear', 'Pengaturan', ['settings']],
  ];
@endphp
<body class="has-bn">
@include('partials.icons')

<header class="topbar">
  <div class="in">
    <a class="brand" href="{{ route('dashboard') }}"><svg aria-hidden="true"><use href="#i-logo"/></svg><span>Smart Home Alert</span></a>
    <nav class="tabs" aria-label="Menu utama">
      @foreach ($nav as [$route, $ico, $label, $match])
        <a class="tab" href="{{ route($route) }}" @if (request()->routeIs(...$match)) aria-current="page" @endif><x-icon :n="$ico"/>{{ $label }}</a>
      @endforeach
    </nav>
    <div class="right">
      <a class="iconbtn" id="bell" href="{{ route('alerts') }}" aria-label="Peringatan"><x-icon n="bell"/></a>
      <a class="avatar" href="{{ route('settings') }}" aria-label="Pengaturan akun">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</a>
    </div>
  </div>
</header>

@yield('top')

<main class="in">
  @if (session('status'))<div class="flash" role="status">{{ session('status') }}</div>@endif
  @if (session('token'))
    <div class="flash">
      <b>Token alat (hanya ditampilkan sekali):</b>
      <div class="tokenbox">{{ session('token') }}</div>
      Salin ke <code>DEVICE_TOKEN</code> di kode ESP.
    </div>
  @endif
  @if ($errors->any())
    <div class="errors" role="alert"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif
  @yield('content')
</main>

<nav class="bn" aria-label="Menu utama">
  @foreach ($nav as [$route, $ico, $label, $match])
    <a href="{{ route($route) }}" @if (request()->routeIs(...$match)) aria-current="page" @endif><x-icon :n="$ico"/>{{ $label }}</a>
  @endforeach
</nav>

<dialog id="dlg" aria-labelledby="dlg-title">
  <h3 id="dlg-title"></h3>
  <p id="dlg-text"></p>
  <button type="button" class="btn" id="dlg-ok">Ya</button>
  <button type="button" class="btn ghost" id="dlg-cancel">Batal</button>
</dialog>

<script src="{{ asset('js/ui.js') }}"></script>
@stack('scripts')
</body>
</html>
