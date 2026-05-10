{{-- Menggunakan layout utama dari resources/views/template/app.blade.php --}}
@extends('template.app')

@section('content')

{{-- Sapaan untuk karyawan yang login --}}
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold">Dashboard Karyawan</h4>
        <p class="text-muted">Selamat datang, {{ $karyawan->nama }}!</p>
    </div>
</div>

{{-- Kartu ringkasan info karyawan --}}
<div class="row mb-4">

    {{-- Kartu gaji bulan ini --}}
    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                <div>
                    <p class="text-muted mb-0">Gaji Bulan Ini</p>
                    {{-- Cek apakah data gaji bulan ini ada atau belum --}}
                    @if($gajiBulanIni)
                        <h5 class="fw-bold mb-0">Rp {{ number_format($gajiBulanIni->gaji_bersih, 0, ',', '.') }}</h5>
                    @else
                        <h5 class="fw-bold mb-0 text-muted">Belum ada</h5>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu jabatan --}}
    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                
                <div>
                    <p class="text-muted mb-0">Jabatan</p>
                    <h5 class="fw-bold mb-0">{{ $karyawan->jabatan }}</h5>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu departemen --}}
    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                
                <div>
                    <p class="text-muted mb-0">Departemen</p>
                    <h5 class="fw-bold mb-0">{{ $karyawan->departemen }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel riwayat gaji --}}
<div class="card p-4">
    <h5 class="fw-bold mb-4">Riwayat Gaji</h5>

    @php
        // Array nama bulan untuk konversi angka ke teks
        $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    @endphp

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Periode</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Potongan</th>
                    <th>Gaji Bersih</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Loop semua riwayat gaji karyawan ini --}}
                @forelse($riwayatGaji as $index => $g)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $namaBulan[$g->bulan] }} {{ $g->tahun }}</td>
                        <td>Rp {{ number_format($g->gaji_pokok, 0, ',', '.') }}</td>
                        <td class="text-success">+ Rp {{ number_format($g->total_tunjangan, 0, ',', '.') }}</td>
                        <td class="text-danger">- Rp {{ number_format($g->total_potongan, 0, ',', '.') }}</td>
                        <td class="fw-bold">Rp {{ number_format($g->gaji_bersih, 0, ',', '.') }}</td>
                        <td>
                            @if($g->status === 'final')
                                <span class="badge bg-success">Final</span>
                            @else
                                <span class="badge bg-warning text-dark">Draft</span>
                            @endif
                        </td>
                        <td>
                            {{-- Tombol lihat slip gaji --}}
                            <a href="{{ route('karyawan.slip-gaji', $g->id) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-eye me-1"></i> Lihat Slip
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada riwayat gaji</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
