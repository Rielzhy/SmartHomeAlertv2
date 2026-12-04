@extends('layouts.guest')
@section('title', 'Masuk')
@section('content')
<h1>Masuk</h1>
<form method="POST" action="{{ route('login') }}">
  @csrf
  <div class="field"><label for="email">Email</label><input class="inp" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="budi@mail.com"></div>
  <div class="field">
    <label for="password">Kata sandi</label>
    <div class="pw"><input class="inp" id="password" type="password" name="password" required autocomplete="current-password"><button class="eye" type="button" data-eye aria-label="Tampilkan atau sembunyikan kata sandi"><x-icon n="eye"/></button></div>
  </div>
  <div class="field"><label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label></div>
  <button class="btn block">Masuk</button>
</form>
<p class="alt mute">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection
