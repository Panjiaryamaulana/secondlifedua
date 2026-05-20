<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'SecondLife — Jual Beli Barang Mahasiswa')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #2D6A4F; --primary-dark: #1B4332; --accent: #52B788;
      --bg: #F8FAF9; --card: #fff; --border: #E0EDE6;
      --text: #1C2B22; --text2: #5A7268; --danger: #A32D2D;
      --warn: #BA7517; --info: #185FA5;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); font-size: 14px; }
    a { color: var(--primary); text-decoration: none; }
    a:hover { color: var(--primary-dark); }

    /* NAV */
    .navbar { background: var(--primary-dark); color: #fff; padding: 0 2rem; display: flex; align-items: center; height: 56px; gap: 1rem; position: sticky; top: 0; z-index: 100; }
    .navbar-brand { font-size: 1.2rem; font-weight: 700; color: #fff; letter-spacing: -0.5px; }
    .navbar-brand span { color: var(--accent); }
    .navbar-nav { display: flex; align-items: center; gap: 0.25rem; margin-left: auto; }
    .nav-link { color: rgba(255,255,255,0.85); padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 500; transition: background 0.15s; }
    .nav-link:hover { background: rgba(255,255,255,0.1); color: #fff; }
    .nav-link.active { background: rgba(255,255,255,0.15); color: #fff; }
    .btn-nav { background: var(--accent); color: #fff !important; border-radius: 6px; padding: 6px 14px; font-weight: 600; font-size: 13px; }
    .btn-nav:hover { background: #3a9970; }

    /* CONTAINER */
    .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
    .page { padding: 2rem 0; }

    /* CARDS */
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 1.5rem; }

    /* BUTTONS */
    .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: all 0.15s; }
    .btn-primary { background: var(--primary); color: #fff; }
    .btn-primary:hover { background: var(--primary-dark); }
    .btn-accent { background: var(--accent); color: #fff; }
    .btn-accent:hover { background: #3a9970; }
    .btn-outline { background: transparent; border: 1.5px solid var(--border); color: var(--text2); }
    .btn-outline:hover { border-color: var(--primary); color: var(--primary); }
    .btn-danger { background: var(--danger); color: #fff; }
    .btn-danger:hover { background: #7a1f1f; }
    .btn-sm { padding: 5px 10px; font-size: 12px; }
    .btn-full { width: 100%; justify-content: center; }

    /* FORMS */
    .form-group { margin-bottom: 1rem; }
    .form-label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 5px; color: var(--text2); }
    .form-control { width: 100%; padding: 9px 12px; border: 1.5px solid var(--border); border-radius: 8px; font-size: 14px; background: #fff; color: var(--text); transition: border 0.15s; }
    .form-control:focus { outline: none; border-color: var(--accent); }
    select.form-control { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%235A7268' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; padding-right: 30px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-error { font-size: 12px; color: var(--danger); margin-top: 4px; }

    /* ALERTS */
    .alert { padding: 12px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; margin-bottom: 1rem; }
    .alert-success { background: #EAF3DE; color: #3B6D11; }
    .alert-error   { background: #FCEBEB; color: var(--danger); }
    .alert-warning  { background: #FAEEDA; color: var(--warn); }
    .alert-info    { background: #E6F1FB; color: var(--info); }

    /* BADGES */
    .badge { display: inline-block; padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .badge-success { background: #EAF3DE; color: #3B6D11; }
    .badge-warning { background: #FAEEDA; color: var(--warn); }
    .badge-danger  { background: #FCEBEB; color: var(--danger); }
    .badge-info    { background: #E6F1FB; color: var(--info); }
    .badge-gray    { background: #F0F0F0; color: #555; }

    /* PRODUK GRID */
    .produk-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.25rem; }
    .produk-card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; transition: box-shadow 0.15s, transform 0.15s; cursor: pointer; }
    .produk-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.10); transform: translateY(-2px); }
    .produk-card-img { width: 100%; height: 180px; object-fit: cover; background: #EFF5F1; display: flex; align-items: center; justify-content: center; }
    .produk-card-img img { width: 100%; height: 100%; object-fit: cover; }
    .produk-card-body { padding: 12px; }
    .produk-card-title { font-weight: 600; font-size: 14px; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .produk-card-price { color: var(--primary); font-weight: 700; font-size: 15px; }
    .produk-card-meta { font-size: 11px; color: var(--text2); margin-top: 6px; display: flex; justify-content: space-between; }

    /* AUTH */
    .auth-wrap { min-height: calc(100vh - 56px); display: flex; align-items: center; justify-content: center; padding: 2rem; }
    .auth-box { background: var(--card); border: 1px solid var(--border); border-radius: 16px; padding: 2.5rem; width: 100%; max-width: 420px; }
    .auth-logo { font-size: 1.5rem; font-weight: 800; color: var(--primary-dark); margin-bottom: 0.5rem; }
    .auth-logo span { color: var(--accent); }
    .auth-title { font-size: 1.2rem; font-weight: 700; margin-bottom: 0.25rem; }
    .auth-sub { color: var(--text2); font-size: 13px; margin-bottom: 1.5rem; }

    /* FOOTER */
    footer { background: var(--primary-dark); color: rgba(255,255,255,0.6); text-align: center; padding: 1.5rem; font-size: 13px; margin-top: 4rem; }
    footer strong { color: #fff; }

    /* TABLE */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 10px 12px; border-bottom: 1px solid var(--border); text-align: left; font-size: 13px; }
    th { background: #F4F9F6; font-weight: 600; color: var(--text2); }
    tr:hover td { background: #FAFCFB; }

    /* PAGINATION */
    .pagination { display: flex; gap: 6px; justify-content: center; margin-top: 2rem; }
    .pagination a, .pagination span { padding: 6px 12px; border-radius: 6px; font-size: 13px; border: 1px solid var(--border); color: var(--text2); }
    .pagination a:hover { background: var(--primary); color: #fff; border-color: var(--primary); }
    .pagination .active span { background: var(--primary); color: #fff; border-color: var(--primary); }

    @media (max-width: 768px) {
      .form-row { grid-template-columns: 1fr; }
      .navbar { padding: 0 1rem; }
      .container { padding: 0 1rem; }
    }
  </style>
  @stack('styles')
</head>
<body>

<nav class="navbar">
  <a href="{{ route('home') }}" class="navbar-brand">Second<span>Life</span></a>
  <div class="navbar-nav">
    @guest
      <a href="{{ route('home') }}" class="nav-link">Beranda</a>
      <a href="{{ route('login') }}" class="nav-link">Masuk</a>
      <a href="{{ route('register') }}" class="btn-nav nav-link">Daftar</a>
    @else
      @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="nav-link">Admin Panel</a>
      @else
        <a href="{{ route('home') }}" class="nav-link">Beranda</a>
        <a href="{{ route('transaksi.index') }}" class="nav-link">Transaksi</a>
        @if(auth()->user()->isPenjual())
          <a href="{{ route('penjual.dashboard') }}" class="nav-link">Dashboard Penjual</a>
        @else
          <a href="{{ route('daftar.penjual') }}" class="nav-link">Jadi Penjual</a>
        @endif
      @endif
      <a href="{{ route('profil') }}" class="nav-link">{{ auth()->user()->nama }}</a>
      <form method="POST" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button class="btn-nav nav-link" style="cursor:pointer;background:rgba(255,255,255,0.15)">Keluar</button>
      </form>
    @endguest
  </div>
</nav>

@if(session('success'))
  <div class="container"><div class="alert alert-success" style="margin-top:1rem">{{ session('success') }}</div></div>
@endif
@if(session('error'))
  <div class="container"><div class="alert alert-error" style="margin-top:1rem">{{ session('error') }}</div></div>
@endif

@yield('content')

<footer>
  &copy; {{ date('Y') }} <strong>SecondLife</strong> — Marketplace Preloved Mahasiswa
</footer>

@stack('scripts')
</body>
</html>
