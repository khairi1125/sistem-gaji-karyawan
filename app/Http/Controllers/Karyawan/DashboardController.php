<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Gaji;
use App\Models\Tunjangan;
use App\Models\Potongan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Tampilkan dashboard karyawan
    public function index()
    {
        $user     = Auth::user();
        $karyawan = $user->karyawan;

        // Ambil gaji bulan ini
        $gajiBulanIni = Gaji::where('karyawan_id', $karyawan->id)
            ->where('bulan', date('n'))
            ->where('tahun', date('Y'))
            ->first();

        // Ambil semua riwayat gaji
        $riwayatGaji = Gaji::where('karyawan_id', $karyawan->id)
            ->latest()
            ->get();

        return view('karyawan.dashboard', compact(
            'karyawan',
            'gajiBulanIni',
            'riwayatGaji'
        ));
    }

    // Tampilkan slip gaji karyawan
    public function slipGaji(Gaji $gaji)
    {
        $user     = Auth::user();
        $karyawan = $user->karyawan;

        // Pastikan karyawan hanya bisa lihat slip gaji miliknya sendiri
        if ($gaji->karyawan_id !== $karyawan->id) {
            abort(403, 'Anda tidak punya akses ke slip gaji ini!');
        }

        $tunjangan = Tunjangan::where('gaji_id', $gaji->id)->get();
        $potongan  = Potongan::where('gaji_id', $gaji->id)->get();

        return view('karyawan.slip-gaji', compact('gaji', 'tunjangan', 'potongan'));
    }
}