@extends('layouts.app')
@section('title','Semua Transaksi')
@section('content')
<div class="container page">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.5rem">🛍️ Semua Transaksi</h1>
  <div class="card">
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Produk</th><th>Pembeli</th><th>Penjual</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
          @foreach($transaksiList as $t)
            @php $p=$t->detail->first()?->produk; @endphp
            <tr>
              <td>{{ $t->id_transaksi }}</td>
              <td style="font-size:13px">{{ $p->nama_produk ?? '-' }}</td>
              <td style="font-size:13px">{{ $t->pembeli->nama ?? '-' }}</td>
              <td style="font-size:13px">{{ $t->penjual->nama ?? '-' }}</td>
              <td style="font-weight:700;color:var(--primary)">{{ $t->formatTotal() }}</td>
              <td><span class="badge {{ match($t->status){'selesai','dikonfirmasi'=>'badge-success','dibatalkan'=>'badge-danger',default=>'badge-warning'} }}">{{ $t->labelStatus() }}</span></td>
              <td style="font-size:12px">{{ $t->created_at->format('d M Y') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  {{ $transaksiList->links() }}
</div>
@endsection
