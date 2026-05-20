@extends('layouts.app')
@section('title', 'SecondLife — Jual Beli Barang Mahasiswa')

@section('content')
<div class="container page">

  {{-- HERO --}}
  <div class="card" style="background:linear-gradient(135deg,var(--primary-dark),var(--primary));color:#fff;margin-bottom:2rem;padding:2.5rem 2rem">
    <h1 style="font-size:1.8rem;font-weight:800;margin-bottom:0.5rem">Jual Beli Barang Mahasiswa 🎓</h1>
    <p style="opacity:0.85;margin-bottom:1.5rem">{{ number_format($totalProduk) }} produk tersedia dari sesama mahasiswa</p>
    <form method="GET" action="{{ route('home') }}" style="display:flex;gap:8px;max-width:500px">
      <input class="form-control" name="q" value="{{ $q }}" placeholder="Cari produk, penjual..." style="flex:1">
      <button class="btn btn-accent" type="submit">Cari</button>
    </form>
  </div>

  <div style="display:grid;grid-template-columns:220px 1fr;gap:1.5rem;align-items:start">

    {{-- SIDEBAR --}}
    <aside>
      <div class="card" style="margin-bottom:1rem">
        <h3 style="font-size:13px;font-weight:700;color:var(--text2);margin-bottom:0.75rem;text-transform:uppercase;letter-spacing:0.5px">Kategori</h3>
        <a href="{{ route('home') }}" class="nav-link" style="display:block;padding:5px 0;font-size:13px;color:{{ !$katId ? 'var(--primary)' : 'var(--text2)' }};font-weight:{{ !$katId ? '600' : '400' }}">
          Semua ({{ $totalProduk }})
        </a>
        @foreach($kategoriList as $kat)
          <a href="{{ route('home', array_merge(request()->except('kategori','page'), ['kategori'=>$kat->id_kategori])) }}"
             style="display:flex;justify-content:space-between;padding:5px 0;font-size:13px;color:{{ $katId==$kat->id_kategori ? 'var(--primary)' : 'var(--text2)' }};font-weight:{{ $katId==$kat->id_kategori ? '600' : '400' }}">
            <span>{{ $kat->nama_kategori }}</span>
            <span style="background:#EFF5F1;border-radius:20px;padding:1px 7px;font-size:11px">{{ $kat->produk_count }}</span>
          </a>
        @endforeach
      </div>

      <div class="card">
        <h3 style="font-size:13px;font-weight:700;color:var(--text2);margin-bottom:0.75rem;text-transform:uppercase;letter-spacing:0.5px">Filter</h3>
        <form method="GET" action="{{ route('home') }}">
          @if($q) <input type="hidden" name="q" value="{{ $q }}"> @endif
          @if($katId) <input type="hidden" name="kategori" value="{{ $katId }}"> @endif

          <div class="form-group">
            <label class="form-label">Kondisi</label>
            <select class="form-control" name="kondisi">
              <option value="">Semua</option>
              <option value="Baru" {{ $kondisi=='Baru'?'selected':'' }}>Baru</option>
              <option value="Bekas" {{ $kondisi=='Bekas'?'selected':'' }}>Bekas</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Harga Min</label>
            <input class="form-control" name="min_harga" type="number" value="{{ $minHarga ?: '' }}" placeholder="0">
          </div>
          <div class="form-group">
            <label class="form-label">Harga Max</label>
            <input class="form-control" name="max_harga" type="number" value="{{ $maxHarga ?: '' }}" placeholder="0">
          </div>
          <button class="btn btn-primary btn-full" type="submit">Terapkan</button>
        </form>
      </div>
    </aside>

    {{-- PRODUK --}}
    <main>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
        <p style="font-size:13px;color:var(--text2)">{{ $produkList->count() }} produk ditemukan</p>
        <form method="GET" action="{{ route('home') }}" style="display:flex;gap:6px;align-items:center">
          @if($q) <input type="hidden" name="q" value="{{ $q }}"> @endif
          @if($katId) <input type="hidden" name="kategori" value="{{ $katId }}"> @endif
          @if($kondisi) <input type="hidden" name="kondisi" value="{{ $kondisi }}"> @endif
          <label style="font-size:13px;color:var(--text2)">Urutkan:</label>
          <select class="form-control" name="sort" onchange="this.form.submit()" style="width:auto">
            <option value="" {{ !$sort?'selected':'' }}>Terbaru</option>
            <option value="termurah" {{ $sort=='termurah'?'selected':'' }}>Termurah</option>
            <option value="termahal" {{ $sort=='termahal'?'selected':'' }}>Termahal</option>
          </select>
        </form>
      </div>

      @if($produkList->isEmpty())
        <div class="card" style="text-align:center;padding:3rem;color:var(--text2)">
          <div style="font-size:2.5rem;margin-bottom:0.5rem">🔍</div>
          <p>Tidak ada produk ditemukan.</p>
        </div>
      @else
        <div class="produk-grid">
          @foreach($produkList as $produk)
            <a href="{{ route('produk.detail', $produk->id_produk) }}" style="text-decoration:none;color:inherit">
              <div class="produk-card">
                <div class="produk-card-img">
                  @if($produk->foto->isNotEmpty())
                    <img src="{{ asset('storage/produk/'.$produk->foto->first()->foto) }}" alt="{{ $produk->nama_produk }}" loading="lazy">
                  @else
                    <span style="font-size:2.5rem">📦</span>
                  @endif
                </div>
                <div class="produk-card-body">
                  <div class="produk-card-title">{{ $produk->nama_produk }}</div>
                  <div class="produk-card-price">{{ $produk->formatHarga() }}</div>
                  <div class="produk-card-meta">
                    <span>{{ $produk->kondisi }}</span>
                    <span>{{ $produk->penjual->lokasi ?? '-' }}</span>
                  </div>
                </div>
              </div>
            </a>
          @endforeach
        </div>
      @endif
    </main>
  </div>
</div>
@endsection
