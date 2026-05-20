@extends('layouts.app')
@section('title', 'Transaksi Saya — SecondLife')
@section('content')
<div class="container page">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.5rem">📦 Transaksi Saya</h1>

  {{-- Filter --}}
  <div style="display:flex;gap:8px;margin-bottom:1.5rem;flex-wrap:wrap">
    <a href="{{ route('transaksi.index') }}" class="btn {{ !$filter ? 'btn-primary' : 'btn-outline' }} btn-sm">Semua</a>
    <a href="{{ route('transaksi.index', ['status'=>'diproses']) }}" class="btn {{ $filter=='diproses' ? 'btn-primary' : 'btn-outline' }} btn-sm">Diproses</a>
    <a href="{{ route('transaksi.index', ['status'=>'selesai']) }}" class="btn {{ $filter=='selesai' ? 'btn-primary' : 'btn-outline' }} btn-sm">Selesai</a>
    <a href="{{ route('transaksi.index', ['status'=>'dibatalkan']) }}" class="btn {{ $filter=='dibatalkan' ? 'btn-primary' : 'btn-outline' }} btn-sm">Dibatalkan</a>
  </div>

  @forelse($transaksiList as $trx)
    @php $dt = $trx->detail->first(); $produk = $dt?->produk; @endphp
    <div class="card" style="margin-bottom:1rem">
      <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:0.5rem">
        <div style="display:flex;gap:12px;align-items:center">
          @if($produk && $produk->foto->isNotEmpty())
            <img src="{{ asset('storage/produk/'.$produk->foto->first()->foto) }}" style="width:64px;height:64px;object-fit:cover;border-radius:8px" alt="">
          @else
            <div style="width:64px;height:64px;background:#EFF5F1;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1.5rem">📦</div>
          @endif
          <div>
            <p style="font-weight:600;font-size:14px">{{ $produk->nama_produk ?? 'Produk dihapus' }}</p>
            <p style="font-size:12px;color:var(--text2)">Penjual: {{ $trx->penjual->nama ?? '-' }}</p>
            <p style="font-size:12px;color:var(--text2)">{{ $trx->created_at->diffForHumans() }}</p>
          </div>
        </div>
        <div style="text-align:right">
          <p style="font-weight:700;color:var(--primary)">{{ $trx->formatTotal() }}</p>
          <span class="badge {{ match($trx->status) { 'selesai','dikonfirmasi'=>'badge-success', 'dibatalkan'=>'badge-danger', default=>'badge-warning' } }}">
            {{ $trx->labelStatus() }}
          </span>
        </div>
      </div>
      <div style="display:flex;gap:8px;margin-top:1rem;border-top:1px solid var(--border);padding-top:0.75rem">
        <a href="{{ route('transaksi.detail', $trx->id_transaksi) }}" class="btn btn-outline btn-sm">Detail</a>
        <a href="{{ route('chat.index', $trx->id_transaksi) }}" class="btn btn-outline btn-sm">💬 Chat</a>
        @if(in_array($trx->status, ['menunggu_konfirmasi','dikonfirmasi']))
          <form method="POST" action="{{ route('transaksi.aksi', $trx->id_transaksi) }}" onsubmit="return confirm('Batalkan transaksi ini?')">
            @csrf @method('POST')
            <input type="hidden" name="action" value="dibatalkan">
            <button class="btn btn-danger btn-sm" type="submit">Batalkan</button>
          </form>
        @endif
        @if($trx->status === 'dikonfirmasi')
          <form method="POST" action="{{ route('transaksi.aksi', $trx->id_transaksi) }}">
            @csrf
            <input type="hidden" name="action" value="selesai">
            <button class="btn btn-accent btn-sm" type="submit">✅ Selesai</button>
          </form>
        @endif
      </div>
    </div>
  @empty
    <div class="card" style="text-align:center;padding:3rem;color:var(--text2)">
      <div style="font-size:2.5rem;margin-bottom:0.5rem">📭</div>
      <p>Belum ada transaksi.</p>
      <a href="{{ route('home') }}" class="btn btn-primary" style="margin-top:1rem">Mulai Belanja</a>
    </div>
  @endforelse
</div>
@endsection
