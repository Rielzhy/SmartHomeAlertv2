@extends('layouts.app')
@section('title', 'Sensor')

@php($online = $devices->filter(fn ($d) => $d->isOnline())->count())

@section('top')
<section class="band">
  <div class="in">
    <h1>Sensor</h1>
    <p>Alat yang memantau rumah Anda.</p>
    <div class="status"><x-icon n="check"/><span>{{ $online }} dari {{ $devices->count() }} online</span></div>
  </div>
</section>
@endsection

@section('content')
<div class="sheet">
  <div class="panel">
    @forelse ($devices as $device)
      <details class="item" style="display:block" @if ($errors->any() && old('_device') == $device->id) open @endif>
        <summary style="display:flex;align-items:center;gap:14px;cursor:pointer;list-style:none">
          <span class="ico {{ $device->isOnline() ? 'ok' : 'warn' }}"><x-icon n="cpu"/></span>
          <span class="grow" style="flex:1"><b>{{ $device->location }}</b><small>{{ $device->name }} · batas {{ $device->temp_threshold }}°C</small></span>
          <span class="badge {{ $device->isOnline() ? '' : 'off' }}">{{ $device->isOnline() ? 'Online' : 'Offline' }}</span>
        </summary>

        @unless ($device->isOnline())
          <div class="helpbox">
            Sensor tidak terhubung. Coba langkah ini:
            <ol><li>Periksa baterai</li><li>Periksa koneksi Wi-Fi</li><li>Mulai ulang sensor</li></ol>
          </div>
        @endunless

        <form method="POST" action="{{ route('devices.update', $device->id) }}" style="margin-top:14px">
          @csrf @method('PUT')
          <input type="hidden" name="_device" value="{{ $device->id }}">
          <div class="field"><label>Nama alat</label><input class="inp" name="name" value="{{ $device->name }}" required maxlength="100"></div>
          <div class="field"><label>Lokasi</label><input class="inp" name="location" value="{{ $device->location }}" required maxlength="100"></div>
          <div class="field"><label>Batas suhu (°C)</label><input class="inp" type="number" step="0.1" min="20" max="100" name="temp_threshold" value="{{ $device->temp_threshold }}" required></div>
          <div class="field"><label>Batas jarak (cm)</label><input class="inp" type="number" step="1" min="2" max="400" name="distance_threshold" value="{{ $device->distance_threshold }}" required></div>
          <label class="check"><input type="checkbox" name="motion_armed" value="1" @checked($device->motion_armed)> Aktifkan deteksi gerakan (saat rumah kosong)</label>
          <div class="actions" style="margin-top:12px"><button class="btn">Simpan</button></div>
        </form>

        <div class="actions" style="margin-top:10px">
          <form method="POST" action="{{ route('devices.token', $device->id) }}" data-confirm-title="Buat token baru?" data-confirm-text="Token lama akan berhenti berfungsi." data-confirm-ok="Buat token">@csrf<button class="btn ghost sm">Buat token baru</button></form>
          <form method="POST" action="{{ route('devices.destroy', $device->id) }}" data-confirm-title="Hapus alat?" data-confirm-text="Alat beserta seluruh datanya akan dihapus." data-confirm-ok="Hapus">@csrf @method('DELETE')<button class="btn ghost sm">Hapus</button></form>
        </div>
      </details>
    @empty
      <p class="mute">Belum ada alat. Tambahkan alat pertama Anda di bawah.</p>
    @endforelse

    <p class="eyebrow">Tambah alat</p>
    <form method="POST" action="{{ route('devices.store') }}">
      @csrf
      <div class="field"><label for="dn">Nama alat</label><input class="inp" id="dn" name="name" required maxlength="100" placeholder="ESP32 Dapur"></div>
      <div class="field"><label for="dl">Lokasi</label><input class="inp" id="dl" name="location" required maxlength="100" placeholder="Dapur"></div>
      <div class="field"><label for="dt">Batas suhu (°C)</label><input class="inp" id="dt" type="number" step="0.1" min="20" max="100" name="temp_threshold" value="45" required></div>
      <div class="field"><label for="dd">Batas jarak (cm)</label><input class="inp" id="dd" type="number" step="1" min="2" max="400" name="distance_threshold" value="50" required></div>
      <button class="btn">Tambah alat</button>
    </form>
  </div>
</div>
@endsection
