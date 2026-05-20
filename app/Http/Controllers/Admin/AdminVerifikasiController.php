<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
class AdminVerifikasiController extends Controller {
    public function index() {
        $penjualMenunggu = User::with('roles')
            ->where('status_akun','menunggu')
            ->whereHas('roles', fn($q) => $q->where('nama_role','penjual'))
            ->paginate(20);
        return view('admin.verifikasi', compact('penjualMenunggu'));
    }
    public function proses(Request $request, $id) {
        $user = User::findOrFail($id);
        $request->validate(['status'=>'required|in:aktif,ditolak']);
        $user->update(['status_akun'=>$request->status,'catatan_admin'=>$request->catatan_admin]);
        $msg = $request->status === 'aktif' ? '✅ Penjual diverifikasi!' : 'Penjual ditolak.';
        return back()->with('success', $msg);
    }
}
