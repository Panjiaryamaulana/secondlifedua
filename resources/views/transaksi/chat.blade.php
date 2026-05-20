@extends('layouts.app')
@section('title','Chat Transaksi')
@section('content')
<div class="container page" style="max-width:700px">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1rem">💬 Chat Transaksi</h1>
  <div class="card" style="max-height:500px;overflow-y:auto;display:flex;flex-direction:column;gap:10px;padding:1rem;margin-bottom:1rem">
    @forelse($transaksi->chat as $c)
      @php $mine = $c->id_pengirim === $user->id_user; @endphp
      <div style="display:flex;flex-direction:column;align-items:{{ $mine ? 'flex-end' : 'flex-start' }}">
        <div style="background:{{ $mine ? 'var(--primary)' : '#EFF5F1' }};color:{{ $mine ? '#fff' : 'var(--text)' }};padding:10px 14px;border-radius:{{ $mine ? '12px 12px 0 12px' : '12px 12px 12px 0' }};max-width:75%;font-size:14px">
          {{ $c->pesan }}
        </div>
        <span style="font-size:11px;color:var(--text2);margin-top:4px">{{ $c->pengirim->nama }} · {{ $c->created_at->diffForHumans() }}</span>
      </div>
    @empty
      <p style="text-align:center;color:var(--text2);font-size:13px">Belum ada pesan.</p>
    @endforelse
  </div>
  <div class="card">
    <form method="POST" action="{{ route('chat.store', $transaksi->id_transaksi) }}" style="display:flex;gap:8px">
      @csrf
      <input class="form-control" name="pesan" placeholder="Tulis pesan..." required style="flex:1">
      <button class="btn btn-primary" type="submit">Kirim</button>
    </form>
  </div>
</div>
@endsection
