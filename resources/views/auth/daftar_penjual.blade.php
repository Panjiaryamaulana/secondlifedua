@extends('layouts.app')
@section('title', 'Daftar Penjual — SecondLife')
@section('content')
<div class="auth-wrap">
  <div class="auth-box" style="max-width:480px">
    <div class="auth-logo">Second<span>Life</span></div>
    <h2 class="auth-title">Daftar sebagai Penjual</h2>
    <p class="auth-sub">Perlu verifikasi KTM oleh admin. Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>

    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('daftar.penjual') }}" enctype="multipart/form-data">
      @csrf
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input class="form-control" type="text" name="nama" value="{{ old('nama') }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="email@mahasiswa.ac.id" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Password</label>
          <input class="form-control" type="password" name="password" placeholder="Min 6 karakter" required>
        </div>
        <div class="form-group">
          <label class="form-label">Konfirmasi Password</label>
          <input class="form-control" type="password" name="password_confirmation" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">No. WhatsApp</label>
          <input class="form-control" type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
        </div>
        <div class="form-group">
          <label class="form-label">Lokasi / Kampus</label>
          <input class="form-control" type="text" name="lokasi" value="{{ old('lokasi') }}" placeholder="UGM Yogyakarta" required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Foto KTM (Kartu Tanda Mahasiswa)</label>
        <input class="form-control" type="file" name="foto_ktm" accept="image/jpg,image/jpeg,image/png" required>
        <small style="color:var(--text2);font-size:11px">Format JPG/PNG, maksimal 2MB. Wajib terlihat jelas.</small>
      </div>
      <button class="btn btn-primary btn-full" type="submit">Daftar sebagai Penjual</button>
    </form>
  </div>
</div>
@endsection
