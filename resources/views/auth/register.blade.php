@extends('layouts.guest')
@section('title', 'Daftar')
@section('content')
<h1>Daftar</h1>
<form method="POST" action="{{ route('register') }}">
  @csrf
  <div class="field"><label for="name">Nama lengkap</label><input class="inp" id="name" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name" placeholder="Budi Santoso"></div>
  <div class="field"><label for="email">Email</label><input class="inp" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="budi@mail.com"></div>
  <div class="field">
    <label for="password">Kata sandi (min. 8 karakter)</label>
    <div class="pw"><input class="inp" id="password" type="password" name="password" required minlength="8" autocomplete="new-password"><button class="eye" type="button" data-eye aria-label="Tampilkan atau sembunyikan kata sandi"><x-icon n="eye"/></button></div>
  </div>
  <div class="field">
    <label for="password_confirmation">Ulangi kata sandi</label>
    <div class="pw"><input class="inp" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"><button class="eye" type="button" data-eye aria-label="Tampilkan atau sembunyikan kata sandi"><x-icon n="eye"/></button></div>
  </div>
  <button class="btn block">Daftar</button>
</form>
<p class="alt mute">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
