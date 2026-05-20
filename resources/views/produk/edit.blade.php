@extends('layouts.app')
@section('title', 'Edit Produk — SecondLife')
@section('content')
<div class="container page" style="max-width:700px">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.5rem">✏️ Edit Produk</h1>

  <div class="card">
    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('penjual.produk.update', $produk->id_produk) }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <div class="form-group">
        <label class="form-label">Nama Produk</label>
        <input class="form-control" type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <select class="form-control" name="id_kategori" required>
            @foreach($kategori as $k)
              <option value="{{ $k->id_kategori }}" {{ old('id_kategori',$produk->id_kategori)==$k->id_kategori?'selected':'' }}>{{ $k->nama_kategori }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Kondisi</label>
          <select class="form-control" name="kondisi" required>
            <option value="Bekas" {{ old('kondisi',$produk->kondisi)==='Bekas'?'selected':'' }}>Bekas</option>
            <option value="Baru" {{ old('kondisi',$produk->kondisi)==='Baru'?'selected':'' }}>Baru</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Harga (Rp)</label>
          <input class="form-control" type="number" name="harga" value="{{ old('harga', $produk->harga) }}" min="0" required>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select class="form-control" name="status" required>
            <option value="tersedia" {{ old('status',$produk->status)==='tersedia'?'selected':'' }}>Tersedia</option>
            <option value="habis" {{ old('status',$produk->status)==='habis'?'selected':'' }}>Habis</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Deskripsi</label>
        <textarea class="form-control" name="deskripsi" rows="4">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
      </div>

      {{-- Foto existing --}}
      @if($produk->foto->isNotEmpty())
        <div class="form-group">
          <label class="form-label">Foto Saat Ini (centang untuk hapus)</label>
          <div style="display:flex;flex-wrap:wrap;gap:10px">
            @foreach($produk->foto as $foto)
              <div style="position:relative">
                <img src="{{ asset('storage/produk/'.$foto->foto) }}" style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:2px solid var(--border)" alt="">
                <label style="position:absolute;top:4px;right:4px;background:rgba(163,45,45,0.9);color:#fff;border-radius:50%;width:20px;height:20px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:11px">
                  <input type="checkbox" name="hapus_foto[]" value="{{ $foto->id_foto }}" style="display:none" onchange="this.parentElement.style.background=this.checked?'rgba(163,45,45,0.9)':'rgba(0,0,0,0.5)'">✕
                </label>
              </div>
            @endforeach
          </div>
        </div>
      @endif

      <div class="form-group">
        <label class="form-label">Tambah Foto Baru</label>
        <input class="form-control" type="file" name="foto_baru[]" multiple accept="image/jpg,image/jpeg,image/png,image/webp">
      </div>

      <div style="display:flex;gap:8px">
        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
        <a href="{{ route('penjual.dashboard') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
