{{-- Menggunakan layout utama dari resources/views/template/app.blade.php --}}
@extends('template.app')

@section('content')

{{-- Judul halaman dan tombol tambah karyawan --}}
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold">Data Karyawan</h4>
            <p class="text-muted">Kelola data seluruh karyawan</p>
        </div>
        <a href="{{ route('admin.karyawan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Karyawan
        </a>
    </div>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Departemen</th>
                    <th>Gaji Pokok</th>
                    <th>No. Telp</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- @forelse = loop data, otomatis tampilkan @empty jika data kosong --}}
                @forelse($karyawan as $index => $k)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $k->nik }}</td>
                        <td>{{ $k->nama }}</td>
                        <td>{{ $k->jabatan }}</td>
                        <td>{{ $k->departemen }}</td>
                        {{-- number_format: format angka dengan pemisah ribuan --}}
                        <td>Rp {{ number_format($k->gaji_pokok, 0, ',', '.') }}</td>
                        {{-- ?? '-' artinya: tampilkan '-' jika no_telp kosong/null --}}
                        <td>{{ $k->no_telp ?? '-' }}</td>
                        <td>
                            {{-- Tombol edit --}}
                            <a href="{{ route('admin.karyawan.edit', $k->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            {{-- Form hapus: pakai @method('DELETE') karena HTML form tidak support method DELETE --}}
                            <form action="{{ route('admin.karyawan.destroy', $k->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin hapus karyawan ini?')">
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
                        <td colspan="8" class="text-center text-muted">Belum ada data karyawan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
