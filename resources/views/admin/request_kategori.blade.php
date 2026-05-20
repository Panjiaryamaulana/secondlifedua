@extends('layouts.app')
@section('title','Request Kategori')
@section('content')
<div class="container page">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.5rem">📨 Request Kategori</h1>
  @forelse($list as $r)
    <div class="card" style="margin-bottom:1rem">
      <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:1rem">
        <div>
          <p style="font-weight:700">{{ $r->nama_usulan }}</p>
          <p style="font-size:13px;color:var(--text2)">Oleh: {{ $r->user->nama }} · {{ $r->created_at->format('d M Y') }}</p>
          @if($r->alasan)<p style="font-size:13px">Alasan: {{ $r->alasan }}</p>@endif
          @if($r->catatan_admin)<p style="font-size:12px;color:var(--text2)">Catatan: {{ $r->catatan_admin }}</p>@endif
        </div>
        <div>
          <span class="badge {{ match($r->status){'disetujui'=>'badge-success','ditolak'=>'badge-danger',default=>'badge-warning'} }}">{{ $r->status }}</span>
        </div>
      </div>
      @if($r->status === 'menunggu')
        <div style="display:flex;gap:8px;margin-top:0.75rem;border-top:1px solid var(--border);padding-top:0.75rem">
          <form method="POST" action="{{ route('admin.kategori.proses', $r->id_request) }}">
            @csrf <input type="hidden" name="status" value="disetujui">
            <button class="btn btn-accent btn-sm" type="submit">✅ Setujui</button>
          </form>
          <form method="POST" action="{{ route('admin.kategori.proses', $r->id_request) }}" style="display:flex;gap:6px">
            @csrf <input type="hidden" name="status" value="ditolak">
            <input class="form-control" name="catatan_admin" placeholder="Alasan penolakan..." style="font-size:12px;padding:5px 8px">
            <button class="btn btn-danger btn-sm" type="submit">❌ Tolak</button>
          </form>
        </div>
      @endif
    </div>
  @empty
    <div class="card" style="text-align:center;padding:3rem;color:var(--text2)"><p>Tidak ada request kategori.</p></div>
  @endforelse
  {{ $list->links() }}
</div>
@endsection
