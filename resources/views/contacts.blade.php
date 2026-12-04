@extends('layouts.app')
@section('title', 'Kontak Darurat')

@section('top')
<section class="band">
  <div class="in">
    <h1>Kontak Darurat</h1>
    <p>Orang yang kami hubungi lebih dulu.</p>
    <div class="status"><x-icon n="check"/><span>{{ $contacts->count() }} kontak tersimpan</span></div>
  </div>
</section>
@endsection

@section('content')
<div class="sheet">
  <div class="panel">
    <div class="firecard">
      <b>Pemadam Kebakaran</b>
      <div class="num">113</div>
      <a class="btn danger block" href="tel:113"><x-icon n="phone"/>Hubungi</a>
    </div>

    @foreach ($contacts as $c)
      <div class="item">
        <span class="avatar">{{ mb_strtoupper(mb_substr($c->name, 0, 1)) }}</span>
        <div>
          <b>{{ $c->name }}</b>
          <small>{{ $c->relation ?: 'Kontak' }} · {{ $c->phone }}</small>
        </div>
        <span class="time" style="display:flex;gap:8px">
          <a class="btn sm" href="tel:{{ preg_replace('/[^\d+]/', '', $c->phone) }}">Telepon</a>
          <form method="POST" action="{{ route('contacts.destroy', $c->id) }}" data-confirm-title="Hapus kontak?" data-confirm-text="{{ $c->name }} tidak akan dihubungi lagi." data-confirm-ok="Hapus">
            @csrf @method('DELETE')
            <button class="btn ghost sm" type="submit">Hapus</button>
          </form>
        </span>
      </div>
    @endforeach

    <p class="eyebrow">Tambah kontak</p>
    <form method="POST" action="{{ route('contacts.store') }}">
      @csrf
      <div class="field"><label for="cn">Nama</label><input class="inp" id="cn" name="name" value="{{ old('name') }}" required maxlength="100" placeholder="Siti Santoso"></div>
      <div class="field"><label for="cr">Hubungan</label><input class="inp" id="cr" name="relation" value="{{ old('relation') }}" maxlength="50" placeholder="Ibu, tetangga, dll."></div>
      <div class="field"><label for="cp">Nomor telepon</label><input class="inp" id="cp" name="phone" value="{{ old('phone') }}" required inputmode="tel" placeholder="0812-3456-7890"></div>
      <button class="btn">Tambah kontak</button>
    </form>
  </div>
</div>
@endsection
