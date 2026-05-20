<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Transaksi;
class AdminTransaksiController extends Controller {
    public function index() {
        $transaksiList = Transaksi::with(['pembeli','penjual','detail.produk'])->orderByDesc('created_at')->paginate(20);
        return view('admin.transaksi', compact('transaksiList'));
    }
}
