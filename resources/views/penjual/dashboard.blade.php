@extends('layouts.app')
@section('title', 'Dashboard Penjual — SecondLife')
@section('content')
<div class="container page">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
    <h1 style="font-size:1.3rem;font-weight:700">🏪 Dashboard Penjual</h1>
    <a href="{{ route('penjual.produk.tambah') }}" class="btn btn-primary">+ Tambah Produk</a>
  </div>

  {{-- Stats --}}
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:1rem;margin-bottom:2rem">
    <div class="card" style="text-align:center">
      <div style="font-size:1.8rem;font-weight:800;color:var(--primary)">{{ $produkList->count() }}</div>
      <div style="font-size:12px;color:var(--text2);margin-top:4px">Total Produk</div>
    </div>
    <div class="card" style="text-align:center">
      <div style="font-size:1.8rem;font-weight:800;color:var(--accent)">{{ $statTransaksi['selesai'] ?? 0 }}</div>
      <div style="font-size:12px;color:var(--text2);margin-top:4px">Transaksi Selesai</div>
    </div>
    <div class="card" style="text-align:center">
      <div style="font-size:1.3rem;font-weight:800;color:var(--primary)">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
      <div style="font-size:12px;color:var(--text2);margin-top:4px">Total Pendapatan</div>
    </div>
    <div class="card" style="text-align:center">
      <div style="font-size:1.8rem;font-weight:800;color:var(--warn)">{{ $statTransaksi['menunggu_konfirmasi'] ?? 0 }}</div>
      <div style="font-size:12px;color:var(--text2);margin-top:4px">Menunggu Konfirmasi</div>
    </div>
  </div>

  {{-- Tabs --}}
  <div style="display:flex;gap:4px;border-bottom:2px solid var(--border);margin-bottom:1.5rem">
    @foreach(['produk'=>'📦 Produk','transaksi'=>'🛍️ Transaksi','review'=>'⭐ Review'] as $t=>$label)
      <a href="{{ route('penjual.dashboard', ['tab'=>$t]) }}"
         style="padding:8px 16px;font-size:13px;font-weight:600;border-bottom:2px solid {{ $tab==$t ? 'var(--primary)' : 'transparent' }};color:{{ $tab==$t ? 'var(--primary)' : 'var(--text2)' }};margin-bottom:-2px">
        {{ $label }}
      </a>
    @endforeach
  </div>

  {{-- TAB PRODUK --}}
  @if($tab === 'produk')
    @if($produkList->isEmpty())
      <div class="card" style="text-align:center;padding:3rem;color:var(--text2)">
        <p>Belum ada produk. <a href="{{ route('penjual.produk.tambah') }}">Tambah sekarang</a></p>
      </div>
    @else
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Kondisi</th><th>Status</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            @foreach($produkList as $p)
              <tr>
                <td style="display:flex;align-items:center;gap:10px">
                  @if($p->foto->isNotEmpty())
                    <img src="{{ asset('storage/produk/'.$p->foto->first()->foto) }}" style="width:48px;height:48px;object-fit:cover;border-radius:6px" alt="">
                  @endif
                  <span style="font-weight:600;font-size:13px">{{ $p->nama_produk }}</span>
                </td>
                <td>{{ $p->kategori->nama_kategori }}</td>
                <td>{{ $p->formatHarga() }}</td>
                <td>{{ $p->kondisi }}</td>
                <td><span class="badge {{ $p->status==='tersedia' ? 'badge-success' : 'badge-warning' }}">{{ $p->status }}</span></td>
                <td style="display:flex;gap:6px">
                  <a href="{{ route('produk.detail', $p->id_produk) }}" class="btn btn-outline btn-sm">Lihat</a>
                  <a href="{{ route('penjual.produk.edit', $p->id_produk) }}" class="btn btn-outline btn-sm">Edit</a>
                  <form method="POST" action="{{ route('penjual.produk.hapus', $p->id_produk) }}" onsubmit="return confirm('Hapus produk ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif

  {{-- TAB TRANSAKSI --}}
  @elseif($tab === 'transaksi')
    @forelse($transaksiList as $trx)
      @php $dt = $trx->detail->first(); $produk = $dt?->produk; @endphp
      <div class="card" style="margin-bottom:1rem">
        <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:0.5rem">
          <div>
            <p style="font-weight:700;font-size:14px">{{ $produk->nama_produk ?? '-' }}</p>
            <p style="font-size:12px;color:var(--text2)">Pembeli: {{ $trx->pembeli->nama }} · {{ $trx->created_at->diffForHumans() }}</p>
            @if($trx->jadwalCod)
              <p style="font-size:12px;color:var(--text2)">📅 {{ $trx->jadwalCod->tanggal->format('d M Y') }} · {{ $trx->jadwalCod->waktu }} · {{ $trx->jadwalCod->lokasi_cod }}</p>
            @endif
          </div>
          <div style="text-align:right">
            <p style="font-weight:700;color:var(--primary)">{{ $trx->formatTotal() }}</p>
            <span class="badge {{ match($trx->status) { 'selesai','dikonfirmasi'=>'badge-success', 'dibatalkan'=>'badge-danger', default=>'badge-warning' } }}">
              {{ $trx->labelStatus() }}
            </span>
          </div>
        </div>
        @if($trx->status === 'menunggu_konfirmasi')
          <form method="POST" action="{{ route('penjual.transaksi.aksi', $trx->id_transaksi) }}" style="display:flex;gap:8px;margin-top:0.75rem;border-top:1px solid var(--border);padding-top:0.75rem">
            @csrf
            <input type="hidden" name="status_baru" value="dikonfirmasi">
            <button class="btn btn-accent btn-sm" type="submit">✅ Konfirmasi COD</button>
          </form>
        @elseif($trx->status === 'dikonfirmasi')
          <div style="display:flex;gap:8px;margin-top:0.75rem;border-top:1px solid var(--border);padding-top:0.75rem">
            <form method="POST" action="{{ route('penjual.transaksi.aksi', $trx->id_transaksi) }}">
              @csrf <input type="hidden" name="status_baru" value="selesai">
              <button class="btn btn-primary btn-sm" type="submit">🎉 Tandai Selesai</button>
            </form>
            <form method="POST" action="{{ route('penjual.transaksi.aksi', $trx->id_transaksi) }}" onsubmit="return confirm('Batalkan transaksi ini?')">
              @csrf <input type="hidden" name="status_baru" value="dibatalkan">
              <button class="btn btn-danger btn-sm" type="submit">Batalkan</button>
            </form>
            <a href="{{ route('chat.index', $trx->id_transaksi) }}" class="btn btn-outline btn-sm">💬 Chat</a>
          </div>
        @endif
      </div>
    @empty
      <div class="card" style="text-align:center;padding:3rem;color:var(--text2)">
        <p>Belum ada transaksi.</p>
      </div>
    @endforelse

  {{-- TAB REVIEW --}}
  @elseif($tab === 'review')
    @forelse($reviewList as $r)
      <div class="card" style="margin-bottom:1rem">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px">
          <strong style="font-size:13px">{{ $r->user->nama }} — {{ $r->produk->nama_produk ?? '-' }}</strong>
          <span>{{ str_repeat('⭐', $r->rating) }}</span>
        </div>
        <p style="font-size:13px;color:var(--text2);margin-bottom:0.75rem">{{ $r->komentar }}</p>
        @if($r->balasan_penjual)
          <div style="background:#F4F9F6;border-left:3px solid var(--accent);padding:8px 12px;border-radius:4px;font-size:13px;margin-bottom:0.5rem">
            <strong>Balasanmu:</strong> {{ $r->balasan_penjual }}
          </div>
        @else
          <form method="POST" action="{{ route('penjual.review.balas', $r->id_review) }}" style="display:flex;gap:8px">
            @csrf
            <input class="form-control" name="balasan" placeholder="Tulis balasan..." required style="flex:1;font-size:13px;padding:7px 10px">
            <button class="btn btn-outline btn-sm" type="submit">Balas</button>
          </form>
        @endif
      </div>
    @empty
      <div class="card" style="text-align:center;padding:3rem;color:var(--text2)"><p>Belum ada review.</p></div>
    @endforelse
  @endif
</div>
@endsection
