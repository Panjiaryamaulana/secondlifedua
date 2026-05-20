@extends('layouts.app')
@section('title','Kelola Kategori')
@section('content')
<div class="container page" style="max-width:700px">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.5rem">🏷️ Kelola Kategori</h1>
  <div class="card" style="margin-bottom:1.5rem">
    <h3 style="font-weight:700;font-size:14px;margin-bottom:1rem">Tambah Kategori Baru</h3>
    <form method="POST" action="{{ route('admin.kategori.store') }}" style="display:flex;gap:8px">
      @csrf
      <input class="form-control" name="nama_kategori" placeholder="Nama kategori..." required style="flex:1">
      <button class="btn btn-primary" type="submit">Tambah</button>
    </form>
    @error('nama_kategori')<p class="form-error">{{ $message }}</p>@enderror
  </div>
  <div class="card">
    <div class="table-wrap">
      <table>
        <thead><tr><th>Nama Kategori</th><th>Jumlah Produk</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($kategoriList as $k)
            <tr>
              <td><strong>{{ $k->nama_kategori }}</strong></td>
              <td>{{ $k->produk_count }}</td>
              <td>
                <form method="POST" action="{{ route('admin.kategori.hapus', $k->id_kategori) }}" onsubmit="return confirm('Hapus kategori ini?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
