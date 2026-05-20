@extends('layouts.app')
@section('title', 'Masuk — SecondLife')
@section('content')
<div class="auth-wrap">
  <div class="auth-box">
    <div class="auth-logo">Second<span>Life</span></div>
    <h2 class="auth-title">Masuk ke Akun</h2>
    <p class="auth-sub">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>

    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="email@mahasiswa.ac.id" required>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input class="form-control" type="password" name="password" placeholder="Password kamu" required>
      </div>
      <button class="btn btn-primary btn-full" type="submit">Masuk</button>
    </form>

    <p style="margin-top:1rem;font-size:13px;color:var(--text2);text-align:center">
      Ingin berjualan? <a href="{{ route('daftar.penjual') }}" style="color:var(--accent);font-weight:700">Daftar sebagai Penjual →</a>
    </p>
  </div>
</div>
@endsection
