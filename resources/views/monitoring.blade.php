@extends('layouts.app')
@section('title', 'Pemantauan')

@section('top')
<section class="band">
  <div class="in">
    <h1>Pemantauan</h1>
    <p>Suhu langsung di seluruh rumah.</p>
    <div class="status"><x-icon n="check"/><span id="sub">Memuat…</span></div>
  </div>
</section>
@endsection

@section('content')
<div class="sheet"><div class="panel" id="mon"><p class="mute sm">Memuat data…</p></div></div>
@endsection

@push('scripts')
  @include('partials.live', ['page' => 'monitoring'])
@endpush
