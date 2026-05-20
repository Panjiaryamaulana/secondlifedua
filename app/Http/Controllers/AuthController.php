<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::with('roles')->where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        if ($user->status_akun === 'ditolak') {
            return back()->withErrors(['email' => 'Akun Anda telah ditolak.'])->withInput();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $role = $user->getPrimaryRole();
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', '👑 Selamat datang, Admin!');
        }

        return redirect()->route('home')->with('success', 'Selamat datang, ' . $user->nama . '!');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:150',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required', 'min:6', 'confirmed'],
            'no_hp'    => 'required|string|max:20',
            'lokasi'   => 'nullable|string|max:200',
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $user = User::create([
            'nama'       => $request->nama,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'no_hp'      => $request->no_hp,
            'lokasi'     => $request->lokasi,
            'status_akun'=> 'aktif',
            'created_at' => now(),
        ]);

        $roleId = Role::where('nama_role', 'pembeli')->value('id_role');
        $user->roles()->attach($roleId);

        return redirect()->route('login')->with('success', '✅ Registrasi berhasil! Silakan login.');
    }

    public function showDaftarPenjual()
    {
        $user = Auth::user();
        if ($user instanceof User && $user->isPenjual()) {
            return redirect()->route('penjual.dashboard');
        }
        return view('auth.daftar_penjual');
    }

    public function daftarPenjual(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:150',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required', 'min:6', 'confirmed'],
            'no_hp'    => 'required|string|max:20',
            'lokasi'   => 'required|string|max:200',
            'foto_ktm' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoKtm = null;
        if ($request->hasFile('foto_ktm')) {
            $file    = $request->file('foto_ktm');
            $nama    = 'ktm_' . uniqid() . '.' . $file->extension();
            $file->storeAs('ktm', $nama, 'public');
            $fotoKtm = $nama;
        }

        $user = User::create([
            'nama'        => $request->nama,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'no_hp'       => $request->no_hp,
            'lokasi'      => $request->lokasi,
            'foto_ktm'    => $fotoKtm,
            'status_akun' => 'menunggu',
            'created_at'  => now(),
        ]);

        $user->id_penjual = $user->id_user;
        $user->save();

        $roleId = Role::where('nama_role', 'penjual')->value('id_role');
        $user->roles()->attach($roleId);

        return redirect()->route('login')->with('success', '✅ Pendaftaran penjual berhasil! Tunggu verifikasi admin.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
