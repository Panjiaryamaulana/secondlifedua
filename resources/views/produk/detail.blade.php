@extends('layouts.app')
@section('title', $produk->nama_produk . ' — SecondLife')
@section('content')
<div class="container page">

  {{-- BREADCRUMB --}}
  <p style="font-size:13px;color:var(--text2);margin-bottom:1.5rem">
    <a href="{{ route('home') }}">Beranda</a> › {{ $produk->kategori->nama_kategori }} › {{ $produk->nama_produk }}
  </p>

  <div style="display:grid;grid-template-columns:1fr 380px;gap:2rem;align-items:start">

    {{-- FOTO & INFO --}}
    <div>
      {{-- Foto Gallery --}}
      <div style="border-radius:12px;overflow:hidden;background:#EFF5F1;height:400px;display:flex;align-items:center;justify-content:center;margin-bottom:1rem" id="mainImg">
        @if($produk->foto->isNotEmpty())
          <img id="mainImgEl" src="{{ asset('storage/produk/'.$produk->foto->first()->foto) }}" alt="{{ $produk->nama_produk }}" style="width:100%;height:100%;object-fit:cover">
        @else
          <span style="font-size:4rem">📦</span>
        @endif
      </div>
      @if($produk->foto->count() > 1)
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          @foreach($produk->foto as $foto)
            <img src="{{ asset('storage/produk/'.$foto->foto) }}" onclick="document.getElementById('mainImgEl').src=this.src"
                 style="width:70px;height:70px;object-fit:cover;border-radius:8px;cursor:pointer;border:2px solid var(--border)" alt="">
          @endforeach
        </div>
      @endif

      {{-- Deskripsi --}}
      @if($produk->deskripsi)
        <div class="card" style="margin-top:1.5rem">
          <h3 style="font-size:15px;font-weight:700;margin-bottom:0.75rem">Deskripsi Produk</h3>
          <p style="white-space:pre-wrap;font-size:14px;line-height:1.7;color:var(--text2)">{{ $produk->deskripsi }}</p>
        </div>
      @endif

      {{-- Review --}}
      <div class="card" style="margin-top:1.5rem">
        <h3 style="font-size:15px;font-weight:700;margin-bottom:1rem">
          Ulasan ({{ $produk->review->count() }})
          @if($produk->review->isNotEmpty())
            <span style="color:var(--accent);font-size:14px"> ⭐ {{ $produk->avgRating() }}</span>
          @endif
        </h3>

        @auth
          @if($produk->status === 'habis')
            <form method="POST" action="{{ route('review.store', $produk->id_produk) }}" style="margin-bottom:1.5rem">
              @csrf
              <div style="display:flex;gap:6px;margin-bottom:0.75rem">
                @for($i=1;$i<=5;$i++)
                  <label style="cursor:pointer;font-size:1.5rem">
                    <input type="radio" name="rating" value="{{ $i }}" style="display:none" required>
                    ⭐
                  </label>
                @endfor
              </div>
              <textarea class="form-control" name="komentar" rows="3" placeholder="Tulis ulasanmu..." required style="margin-bottom:0.5rem"></textarea>
              <button class="btn btn-primary" type="submit">Kirim Ulasan</button>
            </form>
          @endif
        @endauth

        @forelse($produk->review as $r)
          <div style="border-bottom:1px solid var(--border);padding:1rem 0">
            <div style="display:flex;justify-content:space-between;margin-bottom:4px">
              <strong style="font-size:13px">{{ $r->user->nama }}</strong>
              <span>{{ str_repeat('⭐', $r->rating) }}</span>
            </div>
            <p style="font-size:13px;color:var(--text2)">{{ $r->komentar }}</p>
            @if($r->balasan_penjual)
              <div style="background:#F4F9F6;border-left:3px solid var(--accent);padding:8px 12px;margin-top:8px;border-radius:4px;font-size:13px">
                <strong>Penjual:</strong> {{ $r->balasan_penjual }}
              </div>
            @endif
          </div>
        @empty
          <p style="color:var(--text2);font-size:13px">Belum ada ulasan.</p>
        @endforelse
      </div>
    </div>

    {{-- SIDEBAR BELI --}}
    <div>
      <div class="card" style="position:sticky;top:80px">
        <div style="display:flex;gap:8px;margin-bottom:0.5rem">
          <span class="badge {{ $produk->kondisi==='Baru' ? 'badge-success' : 'badge-warning' }}">{{ $produk->kondisi }}</span>
          <span class="badge badge-info">{{ $produk->kategori->nama_kategori }}</span>
          @if($produk->status !== 'tersedia')
            <span class="badge badge-danger">Habis</span>
          @endif
        </div>
        <h1 style="font-size:1.2rem;font-weight:700;margin-bottom:0.5rem">{{ $produk->nama_produk }}</h1>
        <div style="font-size:1.6rem;font-weight:800;color:var(--primary);margin-bottom:1rem">{{ $produk->formatHarga() }}</div>

        <div style="background:#F4F9F6;border-radius:10px;padding:12px;margin-bottom:1rem">
          <p style="font-size:13px;font-weight:600;margin-bottom:4px">🏪 Penjual</p>
          <p style="font-size:14px;font-weight:700">{{ $produk->penjual->nama }}</p>
          <p style="font-size:12px;color:var(--text2)">📍 {{ $produk->penjual->lokasi ?? 'Lokasi tidak diset' }}</p>
          @if($produk->penjual->no_hp)
            <a href="{{ $produk->penjual->waLink('Halo, saya tertarik dengan '.$produk->nama_produk.' di SecondLife') }}"
               target="_blank" class="btn btn-accent btn-sm" style="margin-top:8px">💬 Chat WhatsApp</a>
          @endif
        </div>

        @auth
          @if(auth()->user()->id_user !== $produk->penjual->id_user && !auth()->user()->isAdmin())
            @if($produk->status === 'tersedia')
              <a href="{{ route('checkout', $produk->id_produk) }}" class="btn btn-primary btn-full" style="font-size:15px;padding:12px">
                🛒 Beli Sekarang (COD)
              </a>
            @else
              <button class="btn btn-outline btn-full" disabled>Produk Habis</button>
            @endif
          @elseif(auth()->user()->id_user === $produk->penjual->id_user)
            <a href="{{ route('penjual.produk.edit', $produk->id_produk) }}" class="btn btn-outline btn-full">Edit Produk</a>
          @endif
        @else
          <a href="{{ route('login') }}" class="btn btn-primary btn-full">Login untuk Membeli</a>
        @endauth

        <p style="font-size:11px;color:var(--text2);text-align:center;margin-top:0.75rem">
          🤝 Transaksi COD — Ketemu langsung di lokasi yang disepakati
        </p>
      </div>
    </div>
  </div>

  {{-- PRODUK LAIN --}}
  @if($produkLain->isNotEmpty())
    <div style="margin-top:3rem">
      <h2 style="font-size:1rem;font-weight:700;margin-bottom:1rem">Produk Serupa</h2>
      <div class="produk-grid">
        @foreach($produkLain as $p)
          <a href="{{ route('produk.detail', $p->id_produk) }}" style="text-decoration:none;color:inherit">
            <div class="produk-card">
              <div class="produk-card-img">
                @if($p->foto->isNotEmpty())
                  <img src="{{ asset('storage/produk/'.$p->foto->first()->foto) }}" alt="{{ $p->nama_produk }}" loading="lazy">
                @else <span style="font-size:2.5rem">📦</span> @endif
              </div>
              <div class="produk-card-body">
                <div class="produk-card-title">{{ $p->nama_produk }}</div>
                <div class="produk-card-price">{{ $p->formatHarga() }}</div>
              </div>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  @endif
</div>
@endsection
