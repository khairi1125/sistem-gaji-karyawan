<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gaji;
use App\Models\Karyawan;
use App\Models\Tunjangan;
use App\Models\Potongan;
use Illuminate\Http\Request;

class GajiController extends Controller
{
    // Tampilkan semua data gaji
    public function index()
    {
        $gaji = Gaji::with('karyawan')->latest()->get();
        return view('admin.gaji.index', compact('gaji'));
    }

    // Tampilkan form input gaji
    public function create()
    {
        $karyawan = Karyawan::all();
        return view('admin.gaji.create', compact('karyawan'));
    }

    // Simpan data gaji
    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id'       => 'required|exists:karyawan,id',
            'bulan'             => 'required|integer|min:1|max:12',
            'tahun'             => 'required|integer',
            'nama_tunjangan'    => 'nullable|array',
            'nominal_tunjangan' => 'nullable|array',
            'nama_potongan'     => 'nullable|array',
            'nominal_potongan'  => 'nullable|array',
        ]);

        // Cek apakah gaji karyawan ini untuk bulan & tahun yang sama sudah pernah diinput
        $sudahAda = Gaji::where('karyawan_id', $request->karyawan_id)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->exists();

        if ($sudahAda) {
            $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            $karyawan  = Karyawan::find($request->karyawan_id);
            return back()
                ->withInput()
                ->withErrors(['karyawan_id' => "Gaji {$karyawan->nama} untuk bulan {$namaBulan[$request->bulan]} {$request->tahun} sudah pernah diinput!"]);
        }

        // Ambil gaji pokok karyawan
        $karyawan = Karyawan::find($request->karyawan_id);
        $gajiPokok = $karyawan->gaji_pokok;

        // Hitung total tunjangan
        $totalTunjangan = 0;
        if ($request->nama_tunjangan) {
            foreach ($request->nama_tunjangan as $key => $nama) {
                if ($nama && $request->nominal_tunjangan[$key]) {
                    $totalTunjangan += $request->nominal_tunjangan[$key];
                }
            }
        }

        // Hitung total potongan
        $totalPotongan = 0;
        if ($request->nama_potongan) {
            foreach ($request->nama_potongan as $key => $nama) {
                if ($nama && $request->nominal_potongan[$key]) {
                    $totalPotongan += $request->nominal_potongan[$key];
                }
            }
        }

        // Hitung gaji bersih
        $gajiBersih = $gajiPokok + $totalTunjangan - $totalPotongan;

        // Simpan data gaji
        $gaji = Gaji::create([
            'karyawan_id'     => $request->karyawan_id,
            'bulan'           => $request->bulan,
            'tahun'           => $request->tahun,
            'gaji_pokok'      => $gajiPokok,
            'total_tunjangan' => $totalTunjangan,
            'total_potongan'  => $totalPotongan,
            'gaji_bersih'     => $gajiBersih,
            'status'          => 'final',
        ]);

        // Simpan detail tunjangan dengan gaji_id
        if ($request->nama_tunjangan) {
            foreach ($request->nama_tunjangan as $key => $nama) {
                if ($nama && $request->nominal_tunjangan[$key]) {
                    Tunjangan::create([
                        'karyawan_id'    => $request->karyawan_id,
                        'gaji_id'        => $gaji->id,
                        'nama_tunjangan' => $nama,
                        'nominal'        => $request->nominal_tunjangan[$key],
                    ]);
                }
            }
        }

        // Simpan detail potongan dengan gaji_id
        if ($request->nama_potongan) {
            foreach ($request->nama_potongan as $key => $nama) {
                if ($nama && $request->nominal_potongan[$key]) {
                    Potongan::create([
                        'karyawan_id'    => $request->karyawan_id,
                        'gaji_id'        => $gaji->id,
                        'nama_potongan'  => $nama,
                        'nominal'        => $request->nominal_potongan[$key],
                    ]);
                }
            }
        }

        return redirect()->route('admin.gaji.index')->with('success', 'Data gaji berhasil disimpan!');
    }

    // Tampilkan detail gaji / slip gaji
    public function show(Gaji $gaji)
    {
        $gaji->load('karyawan');
        // Filter by gaji_id agar hanya tampil tunjangan/potongan milik gaji ini
        $tunjangan = Tunjangan::where('gaji_id', $gaji->id)->get();
        $potongan  = Potongan::where('gaji_id', $gaji->id)->get();
        return view('admin.gaji.show', compact('gaji', 'tunjangan', 'potongan'));
    }

    // Hapus data gaji
    public function destroy(Gaji $gaji)
    {
        $gaji->delete();
        return redirect()->route('admin.gaji.index')->with('success', 'Data gaji berhasil dihapus!');
    }
}