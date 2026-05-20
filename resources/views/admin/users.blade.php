@extends('layouts.app')
@section('title','Kelola Pengguna')
@section('content')
<div class="container page">
  <h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.5rem">👥 Kelola Pengguna</h1>
  <div class="card">
    <div class="table-wrap">
      <table>
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Daftar</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($users as $u)
            <tr>
              <td><strong>{{ $u->nama }}</strong></td>
              <td style="font-size:12px">{{ $u->email }}</td>
              <td>@foreach($u->roles as $r)<span class="badge badge-info" style="margin-right:2px">{{ $r->nama_role }}</span>@endforeach</td>
              <td><span class="badge {{ $u->status_akun==='aktif'?'badge-success':($u->status_akun==='menunggu'?'badge-warning':'badge-danger') }}">{{ $u->status_akun }}</span></td>
              <td style="font-size:12px">{{ $u->created_at->format('d M Y') }}</td>
              <td>
                @if(!$u->isAdmin())
                  <form method="POST" action="{{ route('admin.users.aksi', $u->id_user) }}" style="display:flex;gap:4px">
                    @csrf
                    <input type="hidden" name="aksi" value="{{ $u->status_akun==='aktif' ? 'ditolak' : 'aktif' }}">
                    <button class="btn btn-sm {{ $u->status_akun==='aktif' ? 'btn-danger' : 'btn-accent' }}" type="submit">
                      {{ $u->status_akun==='aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                  </form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  {{ $users->links() }}
</div>
@endsection
