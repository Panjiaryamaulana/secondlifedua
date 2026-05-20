@extends('layouts.app')
@section('title', 'Admin Dashboard — SecondLife')
@section('content')
<div class="container page">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <h1 style="font-size:1.3rem;font-weight:700">👑 Admin Dashboard</h1>
    <span class="badge badge-success">Admin</span>
  </div>

  {{-- Stats --}}
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:1rem;margin-bottom:2rem">
    <div class="card" style="text-align:center">
      <div style="font-size:2rem;font-weight:800;color:var(--primary)">{{ $totalUsers }}</div>
      <div style="font-size:12px;color:var(--text2);margin-top:4px">Total Pengguna</div>
    </div>
    <div class="card" style="text-align:center">
      <div style="font-size:2rem;font-weight:800;color:var(--accent)">{{ $totalProduk }}</div>
      <div style="font-size:12px;color:var(--text2);margin-top:4px">Produk Aktif</div>
    </div>
    <div class="card" style="text-align:center">
      <div style="font-size:2rem;font-weight:800;color:var(--info)">{{ $totalTransaksi }}</div>
      <div style="font-size:12px;color:var(--text2);margin-top:4px">Total Transaksi</div>
    </div>
    <div class="card" style="text-align:center">
      <div style="font-size:2rem;font-weight:800;color:var(--warn)">{{ $totalKategori }}</div>
      <div style="font-size:12px;color:var(--text2);margin-top:4px">Kategori</div>
    </div>
    @if($userMenunggu > 0)
      <div class="card" style="text-align:center;border-color:var(--warn)">
        <div style="font-size:2rem;font-weight:800;color:var(--warn)">{{ $userMenunggu }}</div>
        <div style="font-size:12px;color:var(--warn);margin-top:4px">Penjual Menunggu</div>
      </div>
    @endif
  </div>

  {{-- Menu --}}
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem">
    @foreach([
      ['route'=>'admin.verifikasi.index','icon'=>'🪪','label'=>'Verifikasi Penjual','badge'=>$userMenunggu,'color'=>'var(--warn)'],
      ['route'=>'admin.users.index','icon'=>'👥','label'=>'Kelola Pengguna','badge'=>0,'color'=>'var(--primary)'],
      ['route'=>'admin.produk.index','icon'=>'📦','label'=>'Kelola Produk','badge'=>0,'color'=>'var(--accent)'],
      ['route'=>'admin.transaksi.index','icon'=>'🛍️','label'=>'Lihat Transaksi','badge'=>$trxMenunggu,'color'=>'var(--info)'],
      ['route'=>'admin.kategori.index','icon'=>'🏷️','label'=>'Kelola Kategori','badge'=>0,'color'=>'var(--primary)'],
      ['route'=>'admin.kategori.requests','icon'=>'📨','label'=>'Request Kategori','badge'=>0,'color'=>'var(--accent)'],
    ] as $m)
      <a href="{{ route($m['route']) }}" style="text-decoration:none">
        <div class="card" style="display:flex;align-items:center;gap:1rem;transition:box-shadow 0.15s" onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,0.1)'" onmouseout="this.style.boxShadow=''">
          <div style="font-size:2rem">{{ $m['icon'] }}</div>
          <div style="flex:1">
            <p style="font-weight:700;font-size:14px;color:var(--text)">{{ $m['label'] }}</p>
          </div>
          @if($m['badge'] > 0)
            <span class="badge badge-warning">{{ $m['badge'] }}</span>
          @endif
        </div>
      </a>
    @endforeach
  </div>
</div>
@endsection
