<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User; use App\Models\Produk; use App\Models\Transaksi; use App\Models\Kategori;
class AdminController extends Controller {
    public function dashboard() {
        return view('admin.dashboard', [
            'totalUsers'     => User::count(),
            'totalProduk'    => Produk::where('status','tersedia')->count(),
            'totalTransaksi' => Transaksi::count(),
            'totalKategori'  => Kategori::count(),
            'userMenunggu'   => User::where('status_akun','menunggu')->count(),
            'trxMenunggu'    => Transaksi::where('status','menunggu_konfirmasi')->count(),
        ]);
    }
}
