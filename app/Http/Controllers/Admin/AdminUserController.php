<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
class AdminUserController extends Controller {
    public function index() {
        $users = User::with('roles')->orderByDesc('id_user')->paginate(20);
        return view('admin.users', compact('users'));
    }
    public function aksi(Request $request, $id) {
        $user = User::findOrFail($id);
        if (in_array($request->aksi, ['aktif','ditolak','menunggu'])) {
            $user->update(['status_akun'=>$request->aksi,'catatan_admin'=>$request->catatan_admin]);
        }
        return back()->with('success','✅ Status user diperbarui!');
    }
}
