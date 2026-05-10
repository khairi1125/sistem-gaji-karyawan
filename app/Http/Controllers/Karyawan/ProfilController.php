<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    // Tampilkan halaman profil karyawan
    public function index()
    {
        // Ambil data user dan data karyawan yang sedang login
        /** @var User $user */
        $user     = Auth::user();
        $karyawan = $user->karyawan;

        return view('karyawan.profil', compact('user', 'karyawan'));
    }

    // Proses update data diri karyawan
    public function update(Request $request)
    {
        /** @var User $user */
        $user     = Auth::user();
        $karyawan = $user->karyawan;

        // Validasi input
        $request->validate([
            'nama'    => 'required|string|max:255',
            'nik'     => 'required|unique:karyawan,nik,' . $karyawan->id, // boleh sama dengan NIK sendiri
            'no_telp' => 'nullable|string',
            'alamat'  => 'nullable|string',
            'email'   => 'required|email|unique:users,email,' . $user->id, // boleh sama dengan email sendiri
        ]);

        // Update data di tabel karyawan
        $karyawan->update([
            'nama'    => $request->nama,
            'nik'     => $request->nik,
            'no_telp' => $request->no_telp,
            'alamat'  => $request->alamat,
        ]);

        // Update nama dan email di tabel users
        $user->update([
            'name'  => $request->nama,
            'email' => $request->email,
        ]);

        return redirect()->route('karyawan.profil')->with('success', 'Data diri berhasil diperbarui!');
    }

    // Proses ganti password
    public function updatePassword(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Validasi: password lama harus benar, password baru minimal 6 karakter
        $request->validate([
            'password_lama'         => 'required',
            'password_baru'         => 'required|min:6|confirmed',
        ]);

        // Cek apakah password lama yang diinput sesuai dengan yang tersimpan
        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai!']);
        }

        // Simpan password baru
        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()->route('karyawan.profil')->with('success', 'Password berhasil diubah!');
    }
}
