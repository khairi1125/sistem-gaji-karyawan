{{-- Menggunakan layout utama dari resources/views/template/app.blade.php --}}
@extends('template.app')

@section('content')

{{-- Array nama bulan untuk konversi angka ke teks (1 = Januari, dst) --}}
@php
    $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
@endphp

{{-- Judul halaman dan tombol aksi --}}
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold">Detail Slip Gaji</h4>
            <p class="text-muted">
                {{ $gaji->karyawan->nama }} &mdash; {{ $namaBulan[$gaji->bulan] }} {{ $gaji->tahun }}
            </p>
        </div>
        <div class="d-flex gap-2">
            {{-- Tombol cetak: memanggil fungsi print bawaan browser --}}
            <button onclick="window.print()" class="btn btn-outline-primary">
                <i class="fas fa-print me-1"></i> Cetak
            </button>
            <a href="{{ route('admin.gaji.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</div>

{{-- Konten slip gaji, id="slipGaji" dipakai CSS print untuk styling cetak --}}
<div class="card p-4" id="slipGaji">

    {{-- Header slip --}}
    <div class="text-center border-bottom pb-3 mb-4">
        <h4 class="fw-bold" style="color: #1a237e;">SLIP GAJI KARYAWAN</h4>
        <p class="text-muted mb-0">{{ $namaBulan[$gaji->bulan] }} {{ $gaji->tahun }}</p>
    </div>

    {{-- Informasi karyawan --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <table class="table table-borderless table-sm">
                <tr>
                    <td class="text-muted" width="140">Nama</td>
                    <td>: <strong>{{ $gaji->karyawan->nama }}</strong></td>
                </tr>
                <tr>
                    <td class="text-muted">NIK</td>
                    <td>: {{ $gaji->karyawan->nik }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Jabatan</td>
                    <td>: {{ $gaji->karyawan->jabatan }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Departemen</td>
                    <td>: {{ $gaji->karyawan->departemen }}</td>
                </tr>
            </table>
        </div>
        <div class="col-md-6">
            <table class="table table-borderless table-sm">
                <tr>
                    <td class="text-muted" width="140">Periode</td>
                    <td>: {{ $namaBulan[$gaji->bulan] }} {{ $gaji->tahun }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Status</td>
                    <td>:
                        @if($gaji->status === 'final')
                            <span class="badge bg-success">Final</span>
                        @else
                            <span class="badge bg-warning text-dark">Draft</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="text-muted">Tanggal Dibuat</td>
                    <td>: {{ $gaji->created_at->format('d M Y') }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Rincian pendapatan dan potongan --}}
    <div class="row">

        {{-- Kolom pendapatan (gaji pokok + tunjangan) --}}
        <div class="col-md-6 mb-3">
            <div class="card border">
                <div class="card-header fw-bold" style="background-color: #e8f5e9;">
                    <i class="fas fa-plus-circle text-success me-1"></i> Pendapatan
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        {{-- Baris gaji pokok --}}
                        <tr>
                            <td class="ps-3">Gaji Pokok</td>
                            <td class="text-end pe-3">Rp {{ number_format($gaji->gaji_pokok, 0, ',', '.') }}</td>
                        </tr>
                        {{-- Loop tunjangan, @forelse tampilkan pesan jika tidak ada --}}
                        @forelse($tunjangan as $t)
                            <tr>
                                <td class="ps-3">{{ $t->nama_tunjangan }}</td>
                                <td class="text-end pe-3">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="ps-3 text-muted fst-italic">Tidak ada tunjangan</td>
                            </tr>
                        @endforelse
                        {{-- Total pendapatan = gaji pokok + total tunjangan --}}
                        <tr class="table-success fw-bold">
                            <td class="ps-3">Total Pendapatan</td>
                            <td class="text-end pe-3">Rp {{ number_format($gaji->gaji_pokok + $gaji->total_tunjangan, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kolom potongan --}}
        <div class="col-md-6 mb-3">
            <div class="card border">
                <div class="card-header fw-bold" style="background-color: #ffebee;">
                    <i class="fas fa-minus-circle text-danger me-1"></i> Potongan
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        @forelse($potongan as $p)
                            <tr>
                                <td class="ps-3">{{ $p->nama_potongan }}</td>
                                <td class="text-end pe-3">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="ps-3 text-muted fst-italic">Tidak ada potongan</td>
                            </tr>
                        @endforelse
                        <tr class="table-danger fw-bold">
                            <td class="ps-3">Total Potongan</td>
                            <td class="text-end pe-3">Rp {{ number_format($gaji->total_potongan, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Kotak gaji bersih --}}
    <div class="p-4 rounded text-white text-center mt-2" style="background-color: #1a237e;">
        <p class="mb-1">GAJI BERSIH DITERIMA</p>
        <h2 class="fw-bold mb-0">Rp {{ number_format($gaji->gaji_bersih, 0, ',', '.') }}</h2>
    </div>
</div>
@endsection

@section('scripts')
{{-- CSS khusus untuk mode cetak (print): sembunyikan elemen yang tidak perlu --}}
<style>
    @media print {
        /* Sembunyikan sidebar, navbar, tombol, dan alert saat dicetak */
        .sidebar, .navbar-top, .btn, .alert { display: none !important; }
        /* Hilangkan margin kiri karena sidebar disembunyikan */
        .main-content { margin-left: 0 !important; }
        /* Hilangkan shadow pada card saat dicetak */
        #slipGaji { box-shadow: none !important; }
    }
</style>
@endsection
