@extends('layouts.guest')
@section('title', 'Verifikasi email')
@section('content')
<div class="big-ico"><x-icon n="mail"/></div>
<h1 style="text-align:center">Cek Email Anda</h1>
<p style="text-align:center">Kami mengirim tautan verifikasi ke <b>{{ auth()->user()->email }}</b>. Klik tautan itu untuk membuka aplikasi.</p>
<form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn block">Kirim ulang tautan</button></form>
<form method="POST" action="{{ route('logout') }}" style="margin-top:10px">@csrf<button class="btn ghost block">Salah email? Keluar</button></form>
@endsection
