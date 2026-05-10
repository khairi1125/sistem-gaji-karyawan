{{-- Menggunakan layout utama dari resources/views/template/app.blade.php --}}
@extends('template.app')

@section('content')

{{-- Judul halaman dan tombol tambah --}}
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold">Data Gaji</h4>
            <p class="text-muted">Kelola penggajian seluruh karyawan</p>
        </div>
        {{-- Tombol menuju halaman input gaji baru --}}
        <a href="{{ route('admin.gaji.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Input Gaji
        </a>
    </div>
</div>

<div class="card p-4">

    {{-- Form filter: menyaring data tabel tanpa reload halaman (pakai JavaScript) --}}
    <div class="row mb-3">
        <div class="col-md-3">
            {{-- Dropdown filter bulan --}}
            <select id="filterBulan" class="form-select">
                <option value="">Semua Bulan</option>
                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $bulan)
                    <option value="{{ $i + 1 }}">{{ $bulan }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            {{-- Dropdown filter tahun, dari tahun ini mundur 4 tahun --}}
            <select id="filterTahun" class="form-select">
                <option value="">Semua Tahun</option>
                @foreach(range(date('Y'), date('Y') - 4) as $tahun)
                    <option value="{{ $tahun }}">{{ $tahun }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            {{-- Input pencarian nama karyawan --}}
            <input type="text" id="filterNama" class="form-control" placeholder="Cari nama karyawan...">
        </div>
    </div>

    {{-- Tabel data gaji --}}
    <div class="table-responsive">
        {{-- id="tabelGaji" dipakai oleh JavaScript untuk filter --}}
        <table class="table table-hover align-middle" id="tabelGaji">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Karyawan</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Potongan</th>
                    <th>Gaji Bersih</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Array nama bulan untuk konversi angka ke teks --}}
                @php
                    $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                @endphp

                {{-- Loop data gaji, @forelse otomatis tampilkan pesan jika kosong --}}
                @forelse($gaji as $index => $g)
                    {{-- data-* dipakai JavaScript untuk filter tanpa reload --}}
                    <tr data-bulan="{{ $g->bulan }}" data-tahun="{{ $g->tahun }}" data-nama="{{ strtolower($g->karyawan->nama) }}">
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $g->karyawan->nama }}</td>
                        <td>{{ $namaBulan[$g->bulan] }}</td>
                        <td>{{ $g->tahun }}</td>
                        <td>Rp {{ number_format($g->gaji_pokok, 0, ',', '.') }}</td>
                        <td class="text-success">+ Rp {{ number_format($g->total_tunjangan, 0, ',', '.') }}</td>
                        <td class="text-danger">- Rp {{ number_format($g->total_potongan, 0, ',', '.') }}</td>
                        <td class="fw-bold">Rp {{ number_format($g->gaji_bersih, 0, ',', '.') }}</td>
                        <td>
                            {{-- Tampilkan badge sesuai status gaji --}}
                            @if($g->status === 'final')
                                <span class="badge bg-success">Final</span>
                            @else
                                <span class="badge bg-warning text-dark">Draft</span>
                            @endif
                        </td>
                        <td>
                            {{-- Tombol lihat detail slip gaji --}}
                            <a href="{{ route('admin.gaji.show', $g->id) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-eye"></i>
                            </a>
                            {{-- Form hapus: pakai @method('DELETE') karena HTML form hanya support GET/POST --}}
                            <form action="{{ route('admin.gaji.destroy', $g->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin hapus data gaji ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Belum ada data gaji</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

{{-- Script JavaScript untuk filter tabel secara real-time --}}
@section('scripts')
<script>
    // Fungsi filter: menyembunyikan baris yang tidak sesuai pilihan filter
    function filterTabel() {
        const bulan = document.getElementById('filterBulan').value;
        const tahun = document.getElementById('filterTahun').value;
        const nama  = document.getElementById('filterNama').value.toLowerCase();

        // Ambil semua baris tabel yang punya atribut data-nama
        const rows = document.querySelectorAll('#tabelGaji tbody tr[data-nama]');

        rows.forEach(row => {
            // Cek apakah baris cocok dengan semua filter
            const cocokBulan = !bulan || row.dataset.bulan === bulan;
            const cocokTahun = !tahun || row.dataset.tahun === tahun;
            const cocokNama  = !nama  || row.dataset.nama.includes(nama);

            // Tampilkan atau sembunyikan baris
            row.style.display = (cocokBulan && cocokTahun && cocokNama) ? '' : 'none';
        });
    }

    // Jalankan filter setiap kali nilai input berubah
    document.getElementById('filterBulan').addEventListener('change', filterTabel);
    document.getElementById('filterTahun').addEventListener('change', filterTabel);
    document.getElementById('filterNama').addEventListener('input', filterTabel);
</script>
@endsection
