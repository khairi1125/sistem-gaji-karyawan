{{-- Menggunakan layout utama dari resources/views/template/app.blade.php --}}
@extends('template.app')

@section('content')

{{-- Judul halaman --}}
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold">Approval Karyawan</h4>
        <p class="text-muted">Daftar akun karyawan yang menunggu persetujuan</p>
    </div>
</div>

<div class="card p-4">
    @forelse($pending as $index => $user)
        <div class="card border mb-3">
            <div class="card-body">
                <div class="row align-items-start">

                    {{-- Info karyawan dari data yang diisi saat register --}}
                    <div class="col-md-8">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-user me-1"></i> {{ $user->name }}
                            <span class="badge bg-warning text-dark ms-2">Pending</span>
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless table-sm mb-0">
                                    <tr>
                                        <td class="text-muted" width="110">Email</td>
                                        <td>: {{ $user->email }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">NIK</td>
                                        {{-- Ambil data karyawan yang terhubung ke user ini --}}
                                        <td>: {{ $user->karyawan->nik ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Jabatan</td>
                                        <td>: {{ $user->karyawan->jabatan ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless table-sm mb-0">
                                    <tr>
                                        <td class="text-muted" width="110">Departemen</td>
                                        <td>: {{ $user->karyawan->departemen ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">No. Telp</td>
                                        <td>: {{ $user->karyawan->no_telp ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Daftar</td>
                                        <td>: {{ $user->created_at->format('d M Y') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Form approve: admin set gaji pokok sekaligus approve --}}
                    <div class="col-md-4">
                        <form action="{{ route('admin.karyawan.approve', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-2">
                                <label class="form-label fw-semibold small">Gaji Pokok (wajib diisi)</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Rp</span>
                                    {{-- Admin wajib isi gaji pokok sebelum approve --}}
                                    <input type="number" name="gaji_pokok" class="form-control"
                                        placeholder="0" min="0" required>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-sm btn-success flex-fill">
                                    <i class="fas fa-check me-1"></i> Approve
                                </button>
                            </div>
                        </form>

                        {{-- Form tolak: terpisah dari form approve --}}
                        <form action="{{ route('admin.karyawan.reject', $user->id) }}" method="POST" class="mt-2"
                            onsubmit="return confirm('Yakin tolak akun {{ $user->name }}?')">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-sm btn-danger w-100">
                                <i class="fas fa-times me-1"></i> Tolak
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    @empty
        {{-- Tampil jika tidak ada yang pending --}}
        <div class="text-center text-muted py-4">
            <i class="fas fa-check-circle fa-3x mb-3" style="color: #c5cae9;"></i>
            <p>Tidak ada akun yang menunggu approval</p>
        </div>
    @endforelse
</div>
@endsection
