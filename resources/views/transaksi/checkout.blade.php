@extends('layouts.app')
@section('title', 'Checkout — SecondLife')
@section('content')
<div class="container page" style="max-width:800px">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.5rem">🛒 Checkout Produk</h1>

  <div style="display:grid;grid-template-columns:1fr 300px;gap:1.5rem;align-items:start">
    <div>
      {{-- Form Jadwal COD --}}
      <div class="card">
        <h2 style="font-size:1rem;font-weight:700;margin-bottom:1.25rem">📅 Jadwal COD</h2>

        @if($errors->any())
          <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('checkout.proses', $produk->id_produk) }}">
          @csrf
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Tanggal</label>
              <input class="form-control" type="date" name="tanggal" value="{{ old('tanggal') }}" min="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
              <label class="form-label">Hari</label>
              <select class="form-control" name="hari" required>
                <option value="">-- Pilih Hari --</option>
                @foreach($hariList as $hari)
                  <option value="{{ $hari }}" {{ old('hari')==$hari?'selected':'' }}>{{ $hari }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Waktu</label>
            <input class="form-control" type="time" name="waktu" value="{{ old('waktu') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Lokasi COD</label>
            <input class="form-control" type="text" name="lokasi_cod" value="{{ old('lokasi_cod') }}" placeholder="Contoh: Depan Perpustakaan Pusat" required>
          </div>
          <div class="form-group">
            <label class="form-label">Catatan (opsional)</label>
            <textarea class="form-control" name="catatan" rows="3" placeholder="Ciri-ciri kamu, keterangan tambahan...">{{ old('catatan') }}</textarea>
          </div>
          <button class="btn btn-primary btn-full" style="padding:12px;font-size:15px" type="submit">
            ✅ Konfirmasi Pesanan
          </button>
        </form>
      </div>
    </div>

    {{-- Summary --}}
    <div class="card" style="position:sticky;top:80px">
      <h3 style="font-size:14px;font-weight:700;margin-bottom:1rem">Ringkasan Pesanan</h3>
      <div style="display:flex;gap:10px;margin-bottom:1rem">
        @if($produk->foto->isNotEmpty())
          <img src="{{ asset('storage/produk/'.$produk->foto->first()->foto) }}" style="width:70px;height:70px;object-fit:cover;border-radius:8px" alt="">
        @endif
        <div>
          <p style="font-weight:600;font-size:13px">{{ $produk->nama_produk }}</p>
          <p style="font-size:12px;color:var(--text2)">{{ $produk->kondisi }} · {{ $produk->kategori->nama_kategori }}</p>
        </div>
      </div>
      <div style="border-top:1px solid var(--border);padding-top:0.75rem">
        <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px">
          <span>Harga</span><span>{{ $produk->formatHarga() }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--text2);margin-bottom:4px">
          <span>Biaya pengiriman</span><span>Gratis (COD)</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-weight:700;font-size:15px;border-top:1px solid var(--border);margin-top:8px;padding-top:8px">
          <span>Total</span><span style="color:var(--primary)">{{ $produk->formatHarga() }}</span>
        </div>
      </div>
      <div style="background:#FFF8E6;border-radius:8px;padding:10px;margin-top:1rem;font-size:12px;color:var(--warn)">
        ⚠️ Bayar langsung ke penjual saat COD. Tidak ada pembayaran online.
      </div>
    </div>
  </div>
</div>
@endsection
