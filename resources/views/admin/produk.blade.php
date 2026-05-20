@extends('layouts.app')
@section('title','Kelola Produk')
@section('content')
<div class="container page">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.5rem">📦 Kelola Produk</h1>
  <div class="card">
    <div class="table-wrap">
      <table>
        <thead><tr><th>Foto</th><th>Produk</th><th>Penjual</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($produkList as $p)
            <tr>
              <td>@if($p->foto->isNotEmpty())<img src="{{ asset('storage/produk/'.$p->foto->first()->foto) }}" style="width:48px;height:48px;object-fit:cover;border-radius:6px">@endif</td>
              <td style="font-size:13px;font-weight:600">{{ $p->nama_produk }}</td>
              <td style="font-size:13px">{{ $p->penjual->nama ?? '-' }}</td>
              <td style="font-size:13px">{{ $p->kategori->nama_kategori }}</td>
              <td style="font-weight:700;color:var(--primary)">{{ $p->formatHarga() }}</td>
              <td><span class="badge {{ $p->status==='tersedia'?'badge-success':'badge-warning' }}">{{ $p->status }}</span></td>
              <td>
                <form method="POST" action="{{ route('admin.produk.hapus',$p->id_produk) }}" onsubmit="return confirm('Hapus produk ini?')">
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
  {{ $produkList->links() }}
</div>
@endsection
