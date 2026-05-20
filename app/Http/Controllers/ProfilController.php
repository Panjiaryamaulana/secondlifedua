<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller {
    public function index() {
        return view('profil', ['user'=>Auth::user()]);
    }
    public function update(Request $request) {
        $user = Auth::user();
        $request->validate([
            'nama'        => 'required|string|max:150',
            'no_hp'       => 'nullable|string|max:20',
            'lokasi'      => 'nullable|string|max:200',
            'password'    => 'nullable|min:6|confirmed',
            'foto_ktm'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $data = $request->only('nama','no_hp','lokasi');
        if ($request->password) $data['password'] = Hash::make($request->password);
        if ($request->hasFile('foto_ktm')) {
            if ($user->foto_ktm) Storage::disk('public')->delete('ktm/'.$user->foto_ktm);
            $file = $request->file('foto_ktm');
            $nama = 'ktm_'.uniqid().'.'.$file->extension();
            $file->storeAs('ktm',$nama,'public');
            $data['foto_ktm'] = $nama;
        }
        $user->update($data);
        return back()->with('success','✅ Profil berhasil diperbarui!');
    }
}
