<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Support\Facades\Storage;
class AdminProdukController extends Controller {
    public function index() {
        $produkList = Produk::with(['penjual','kategori','foto'])->whereIn('status',['tersedia','habis'])->orderByDesc('id_produk')->paginate(20);
        return view('admin.produk', compact('produkList'));
    }
    public function destroy($id) {
        $produk = Produk::findOrFail($id);
        foreach ($produk->foto as $f) Storage::disk('public')->delete('produk/'.$f->foto);
        $produk->update(['status'=>'dihapus']);
        return back()->with('success','Produk dihapus.');
    }
}
