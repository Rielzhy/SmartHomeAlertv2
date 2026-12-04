@extends('layouts.app')
@section('title', 'Beranda')

@section('top')
<section class="hero">
  <div class="in">
    <div class="temp" id="hero-temp">–°C</div>
    <span class="pill warn" id="hero-badge"><x-icon n="clock"/><span>Memuat…</span></span>
    <p class="upd" id="hero-updated">Memuat data…</p>
  </div>
</section>
@endsection

@section('content')
<div class="quick">
  <a class="qcard" href="{{ route('contacts.index') }}"><x-icon n="users"/>Kontak</a>
  <a class="qcard" href="{{ route('devices.index') }}"><x-icon n="cpu"/>Sensor</a>
  <a class="qcard" href="{{ route('history') }}"><x-icon n="clock"/>Riwayat</a>
</div>

<div id="banner" aria-live="assertive"></div>

<section class="panel">
  <div class="panelhead">
    <h2>Peringatan Terbaru</h2>
    <button class="chip" id="enable" type="button">Aktifkan suara &amp; notifikasi</button>
  </div>
  <div id="recent"><p class="mute sm">Memuat data…</p></div>
</section>
@endsection

@push('scripts')
  @include('partials.live', ['page' => 'home'])
@endpush
