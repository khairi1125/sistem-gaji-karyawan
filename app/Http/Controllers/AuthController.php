<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        // Cek status akun
        if ($user && $user->status === 'pending') {
            return back()->withErrors(['email' => 'Akun kamu belum diapprove oleh admin!']);
        }

        if ($user && $user->status === 'rejected') {
            return back()->withErrors(['email' => 'Akun kamu ditolak oleh admin!']);
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();

            // Redirect berdasarkan role
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('karyawan.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah!']);
    }

    // Tampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request)
    {
        // Validasi semua field termasuk data diri karyawan
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:6|confirmed',
            'nik'        => 'required|unique:karyawan',
            'jabatan'    => 'required|string',
            'departemen' => 'required|string',
            'no_telp'    => 'nullable|string',
            'alamat'     => 'nullable|string',
        ]);

        // Buat akun user dengan status pending (menunggu approval admin)
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'karyawan',
            'status'   => 'pending',
        ]);

        // Langsung buat data karyawan, gaji_pokok = 0 dulu (admin yang set nanti saat approve)
        Karyawan::create([
            'user_id'    => $user->id,
            'nik'        => $request->nik,
            'nama'       => $request->name,
            'jabatan'    => $request->jabatan,
            'departemen' => $request->departemen,
            'gaji_pokok' => 0,
            'no_telp'    => $request->no_telp,
            'alamat'     => $request->alamat,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Tunggu approval dari admin.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // AJAX: cek apakah email sudah terdaftar
    // Dipanggil oleh JavaScript di halaman register secara real-time
    public function cekEmail(Request $request)
    {
        $exists = User::where('email', $request->email)->exists();
        return response()->json(['exists' => $exists]);
    }

    // AJAX: cek apakah NIK sudah terdaftar
    // Dipanggil oleh JavaScript di halaman register secara real-time
    public function cekNik(Request $request)
    {
        $exists = Karyawan::where('nik', $request->nik)->exists();
        return response()->json(['exists' => $exists]);
    }
}