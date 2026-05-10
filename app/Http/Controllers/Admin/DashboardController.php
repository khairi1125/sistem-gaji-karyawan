<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\Gaji;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Total karyawan aktif
        $totalKaryawan = Karyawan::count();

        // Total pengeluaran gaji bulan ini
        $totalGajiBulanIni = Gaji::where('bulan', date('n'))
            ->where('tahun', date('Y'))
            ->where('status', 'final')
            ->sum('gaji_bersih');

        // Data gaji per bulan untuk grafik (12 bulan terakhir)
        $dataGrafik = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataGrafik[] = Gaji::where('bulan', $i)
                ->where('tahun', date('Y'))
                ->where('status', 'final')
                ->sum('gaji_bersih');
        }

        return view('admin.dashboard', compact(
            'totalKaryawan',
            'totalGajiBulanIni',
            'dataGrafik'
        ));
    }
}