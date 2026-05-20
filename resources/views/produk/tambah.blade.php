@extends('layouts.app')
@section('title', 'Tambah Produk — SecondLife')
@section('content')
<div class="container page" style="max-width:700px">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.5rem">📦 Tambah Produk Baru</h1>

  <div class="card">
    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('penjual.produk.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="form-group">
        <label class="form-label">Nama Produk</label>
        <input class="form-control" type="text" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Nama produk yang dijual" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <select class="form-control" name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategori as $k)
              <option value="{{ $k->id_kategori }}" {{ old('id_kategori')==$k->id_kategori?'selected':'' }}>{{ $k->nama_kategori }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Kondisi</label>
          <select class="form-control" name="kondisi" required>
            <option value="Bekas" {{ old('kondisi','Bekas')==='Bekas'?'selected':'' }}>Bekas</option>
            <option value="Baru" {{ old('kondisi')==='Baru'?'selected':'' }}>Baru</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Harga (Rp)</label>
        <input class="form-control" type="number" name="harga" value="{{ old('harga') }}" placeholder="0" min="0" required>
      </div>
      <div class="form-group">
        <label class="form-label">Deskripsi</label>
        <textarea class="form-control" name="deskripsi" rows="4" placeholder="Jelaskan kondisi, alasan jual, dll.">{{ old('deskripsi') }}</textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Foto Produk (min 1, bisa lebih)</label>
        <input class="form-control" type="file" name="foto[]" multiple accept="image/jpg,image/jpeg,image/png,image/webp" required>
        <small style="color:var(--text2);font-size:11px">Format JPG/PNG/WEBP, maks 3MB per foto</small>
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn btn-primary" type="submit">Tambah Produk</button>
        <a href="{{ route('penjual.dashboard') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
