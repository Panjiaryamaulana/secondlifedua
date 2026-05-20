@extends('layouts.app')
@section('title','Verifikasi Penjual')
@section('content')
<div class="container page">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.5rem">🪪 Verifikasi Penjual</h1>
  @forelse($penjualMenunggu as $user)
    <div class="card" style="margin-bottom:1rem">
      <div style="display:flex;gap:1rem;align-items:start;flex-wrap:wrap">
        @if($user->foto_ktm)
          <img src="{{ asset('storage/ktm/'.$user->foto_ktm) }}" style="width:120px;height:90px;object-fit:cover;border-radius:8px" alt="KTM">
        @endif
        <div style="flex:1">
          <p style="font-weight:700">{{ $user->nama }}</p>
          <p style="font-size:13px;color:var(--text2)">{{ $user->email }} · {{ $user->no_hp }}</p>
          <p style="font-size:13px;color:var(--text2)">📍 {{ $user->lokasi }}</p>
          <p style="font-size:12px;color:var(--text2)">Daftar: {{ $user->created_at->format('d M Y') }}</p>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px">
          <form method="POST" action="{{ route('admin.verifikasi.proses', $user->id_user) }}">
            @csrf
            <input type="hidden" name="status" value="aktif">
            <button class="btn btn-accent btn-sm" type="submit">✅ Setujui</button>
          </form>
          <form method="POST" action="{{ route('admin.verifikasi.proses', $user->id_user) }}">
            @csrf
            <input type="hidden" name="status" value="ditolak">
            <input class="form-control" name="catatan_admin" placeholder="Alasan penolakan..." style="font-size:12px;padding:5px 8px;margin-bottom:4px">
            <button class="btn btn-danger btn-sm" type="submit">❌ Tolak</button>
          </form>
        </div>
      </div>
    </div>
  @empty
    <div class="card" style="text-align:center;padding:3rem;color:var(--text2)">
      <p>✅ Tidak ada penjual yang menunggu verifikasi.</p>
    </div>
  @endforelse
  {{ $penjualMenunggu->links() }}
</div>
@endsection
