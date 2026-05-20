@extends('layouts.app')
@section('title','Pesanan Berhasil')
@section('content')
<div class="container page" style="max-width:600px;text-align:center">
  <div class="card" style="padding:3rem">
    <div style="font-size:4rem;margin-bottom:1rem">🎉</div>
    <h1 style="font-size:1.5rem;font-weight:800;color:var(--primary);margin-bottom:0.5rem">Pesanan Berhasil!</h1>
    <p style="color:var(--text2);margin-bottom:2rem">Tunggu konfirmasi dari penjual. Cek WhatsApp kamu.</p>
    @php $cod=$transaksi->jadwalCod; $prod=$transaksi->detail->first()?->produk; @endphp
    <div style="background:#F4F9F6;border-radius:12px;padding:1.5rem;text-align:left;margin-bottom:2rem">
      <p style="font-weight:700;margin-bottom:1rem">Ringkasan Pesanan</p>
      <p style="font-size:13px;margin-bottom:4px">📦 {{ $prod->nama_produk ?? '-' }}</p>
      <p style="font-size:13px;margin-bottom:4px">💰 {{ $transaksi->formatTotal() }}</p>
      <p style="font-size:13px;margin-bottom:4px">🏪 Penjual: {{ $transaksi->penjual->nama ?? '-' }}</p>
      @if($cod)
        <p style="font-size:13px;margin-bottom:4px">📅 COD: {{ $cod->tanggal->format('d M Y') }} ({{ $cod->hari }}) {{ $cod->waktu }}</p>
        <p style="font-size:13px">📍 {{ $cod->lokasi_cod }}</p>
      @endif
    </div>
    <div style="display:flex;gap:8px;justify-content:center">
      <a href="{{ route('transaksi.index') }}" class="btn btn-primary">Lihat Transaksi</a>
      <a href="{{ route('home') }}" class="btn btn-outline">Lanjut Belanja</a>
    </div>
  </div>
</div>
@endsection
