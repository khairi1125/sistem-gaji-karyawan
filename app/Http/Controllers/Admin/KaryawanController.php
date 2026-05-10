<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    // Tampilkan semua karyawan yang sudah active (bukan pending/rejected)
    public function index()
    {
        $karyawan = Karyawan::with('user')
            ->whereHas('user', fn($q) => $q->where('status', 'active'))
            ->latest()
            ->get();
        return view('admin.karyawan.index', compact('karyawan'));
    }

    // Tampilkan form tambah karyawan
    public function create()
    {
        return view('admin.karyawan.create');
    }

    // AJAX endpoint: kembalikan data karyawan dalam format JSON
    // Dipanggil oleh JavaScript di form input gaji saat admin pilih karyawan
    public function getData(Karyawan $karyawan)
    {
        return response()->json([
            'id'         => $karyawan->id,
            'nama'       => $karyawan->nama,
            'jabatan'    => $karyawan->jabatan,
            'departemen' => $karyawan->departemen,
            'gaji_pokok' => $karyawan->gaji_pokok,
        ]);
    }
    // Simpan karyawan baru
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'nik'        => 'required|unique:karyawan',
            'jabatan'    => 'required',
            'departemen' => 'required',
            'gaji_pokok' => 'required|numeric',
            'no_telp'    => 'nullable',
            'alamat'     => 'nullable',
        ]);

        // Buat akun user untuk karyawan
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make('karyawan123'),
            'role'     => 'karyawan',
            'status'   => 'active',
        ]);

        // Buat data karyawan
        Karyawan::create([
            'user_id'    => $user->id,
            'nik'        => $request->nik,
            'nama'       => $request->name,
            'jabatan'    => $request->jabatan,
            'departemen' => $request->departemen,
            'gaji_pokok' => $request->gaji_pokok,
            'no_telp'    => $request->no_telp,
            'alamat'     => $request->alamat,
        ]);

        return redirect()->route('admin.karyawan.index')->with('success', 'Karyawan berhasil ditambahkan!');
    }

    // Tampilkan form edit karyawan
    public function edit(Karyawan $karyawan)
    {
        return view('admin.karyawan.edit', compact('karyawan'));
    }

    // Update data karyawan
    public function update(Request $request, Karyawan $karyawan)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $karyawan->user_id,
            'nik'        => 'required|unique:karyawan,nik,' . $karyawan->id,
            'jabatan'    => 'required',
            'departemen' => 'required',
            'gaji_pokok' => 'required|numeric',
            'no_telp'    => 'nullable',
            'alamat'     => 'nullable',
        ]);

        // Update data di tabel karyawan
        $karyawan->update($request->except('email'));

        // Update email dan nama di tabel users juga
        $karyawan->user->update([
            'name'  => $request->nama,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.karyawan.index')->with('success', 'Data karyawan berhasil diupdate!');
    }

    // Hapus karyawan
    public function destroy(Karyawan $karyawan)
    {
        $karyawan->user->delete();
        return redirect()->route('admin.karyawan.index')->with('success', 'Karyawan berhasil dihapus!');
    }

    // Tampilkan daftar user pending
    public function pending()
    {
        // with('karyawan') = eager load relasi, agar data karyawan ikut terambil sekaligus
        $pending = User::with('karyawan')->where('status', 'pending')->latest()->get();
        return view('admin.karyawan.pending', compact('pending'));
    }

    // Approve user: aktifkan akun dan set gaji pokok
    public function approve(Request $request, User $user)
    {
        // Validasi gaji pokok wajib diisi
        $request->validate([
            'gaji_pokok' => 'required|numeric|min:0',
        ]);

        // Aktifkan akun user
        $user->update(['status' => 'active']);

        // Update gaji pokok di data karyawan
        if ($user->karyawan) {
            $user->karyawan->update(['gaji_pokok' => $request->gaji_pokok]);
        }

        return redirect()->route('admin.karyawan.pending')->with('success', 'Karyawan berhasil diapprove!');
    }

    // Tolak user
    public function reject(User $user)
    {
        $user->update(['status' => 'rejected']);
        return redirect()->route('admin.karyawan.pending')->with('success', 'Karyawan berhasil ditolak!');
    }
}