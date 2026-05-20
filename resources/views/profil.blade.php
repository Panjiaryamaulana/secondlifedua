@extends('layouts.app')
@section('title','Profil Saya')
@section('content')
<div class="container page" style="max-width:600px">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.5rem">👤 Profil Saya</h1>
  <div class="card">
    @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
      @csrf
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input class="form-control" type="text" name="nama" value="{{ old('nama',$user->nama) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" value="{{ $user->email }}" disabled style="background:#f5f5f5">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">No. WhatsApp</label>
          <input class="form-control" type="text" name="no_hp" value="{{ old('no_hp',$user->no_hp) }}">
        </div>
        <div class="form-group">
          <label class="form-label">Lokasi / Kampus</label>
          <input class="form-control" type="text" name="lokasi" value="{{ old('lokasi',$user->lokasi) }}">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Password Baru (kosongkan jika tidak ingin ganti)</label>
          <input class="form-control" type="password" name="password" placeholder="Password baru">
        </div>
        <div class="form-group">
          <label class="form-label">Konfirmasi Password</label>
          <input class="form-control" type="password" name="password_confirmation" placeholder="Ulangi password baru">
        </div>
      </div>
      @if($user->isPenjual())
        <div class="form-group">
          <label class="form-label">Update Foto KTM</label>
          @if($user->foto_ktm)
            <img src="{{ asset('storage/ktm/'.$user->foto_ktm) }}" style="width:120px;height:90px;object-fit:cover;border-radius:8px;display:block;margin-bottom:8px" alt="KTM">
          @endif
          <input class="form-control" type="file" name="foto_ktm" accept="image/*">
        </div>
      @endif
      <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
    </form>
  </div>
</div>
@endsection
