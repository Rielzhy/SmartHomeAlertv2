@extends('layouts.app')
@section('title', 'Pengaturan')

@section('top')
<section class="band">
  <div class="in">
    <h1>Pengaturan</h1>
    <p>Kelola rumah dan preferensi Anda.</p>
    <div class="status"><x-icon n="check"/><span>Akun terverifikasi</span></div>
  </div>
</section>
@endsection

@section('content')
<div class="sheet">
  <div class="panel">
    <div class="profile">
      <span class="avatar big">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
      <div><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->email }}</small></div>
    </div>

    <p class="eyebrow">Preferensi</p>
    <form method="POST" action="{{ route('telegram.update') }}">
      @csrf @method('PUT')
      <div class="field">
        <label for="tg">Chat ID Telegram</label>
        <input class="inp" id="tg" name="telegram_chat_id" inputmode="numeric" value="{{ old('telegram_chat_id', auth()->user()->telegram_chat_id) }}">
        <p class="mute sm" style="margin:6px 0 0">Kirim pesan apa saja ke bot Telegram proyek ini, lalu isi Chat ID Anda. Kosongkan untuk mematikan.</p>
      </div>
      <button class="btn">Simpan</button>
    </form>

    <p class="eyebrow">Dukungan</p>
    <a class="linkrow" href="{{ route('contacts.index') }}">
      <span class="ico"><x-icon n="users"/></span>
      <span class="grow"><b>Kontak Darurat</b><small>Orang yang kami hubungi lebih dulu</small></span>
      <x-icon n="chev"/>
    </a>
    <a class="linkrow" href="{{ route('devices.index') }}">
      <span class="ico"><x-icon n="cpu"/></span>
      <span class="grow"><b>Perangkat Terhubung</b><small>Kelola sensor dan hub</small></span>
      <x-icon n="chev"/>
    </a>
    <form method="POST" action="{{ route('logout') }}" data-confirm-title="Keluar dari akun?" data-confirm-text="Anda berhenti menerima peringatan di perangkat ini." data-confirm-ok="Keluar">
      @csrf
      <button class="linkrow danger" type="submit">
        <span class="ico bad"><x-icon n="logout"/></span>
        <span class="grow"><b>Keluar</b><small>Keluar dari Smart Home Alert</small></span>
        <x-icon n="chev"/>
      </button>
    </form>
    <p class="foot">Smart Home Alert · Versi 1.0.0</p>
  </div>
</div>
@endsection
