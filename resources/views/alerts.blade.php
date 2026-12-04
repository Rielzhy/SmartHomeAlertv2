@extends('layouts.app')
@section('title', 'Peringatan')

@section('top')
<section class="band">
  <div class="in">
    <h1>Peringatan</h1>
    <p>Aktivitas rumah Anda dalam satu tempat.</p>
    <div class="status"><x-icon n="check"/><span id="sub">Memuat…</span></div>
  </div>
</section>
@endsection

@section('content')
<div class="sheet">
  <div id="active" aria-live="assertive"></div>
  <div class="panel">
    <div class="chips" role="group" aria-label="Filter peringatan">
      <button class="chip" type="button" data-filter="all" aria-pressed="true">Semua</button>
      <button class="chip" type="button" data-filter="fire" aria-pressed="false">Kebakaran</button>
      <button class="chip" type="button" data-filter="motion" aria-pressed="false">Gerakan</button>
    </div>
    <div id="recent"><p class="mute sm">Memuat data…</p></div>
    <p style="margin-top:12px"><button class="chip" id="enable" type="button">Aktifkan suara &amp; notifikasi</button></p>
  </div>
</div>
@endsection

@push('scripts')
  @include('partials.live', ['page' => 'alerts'])
@endpush
