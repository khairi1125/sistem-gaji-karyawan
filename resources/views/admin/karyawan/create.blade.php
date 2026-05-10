{{-- Menggunakan layout utama dari resources/views/template/app.blade.php --}}
@extends('template.app')

@section('content')

{{-- Judul halaman --}}
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold">Tambah Karyawan</h4>
        <p class="text-muted">Isi form berikut untuk menambah karyawan baru</p>
    </div>
</div>

<div class="card p-4">
    {{-- Form dikirim ke route admin.karyawan.store (KaryawanController@store) --}}
    <form action="{{ route('admin.karyawan.store') }}" method="POST">
        @csrf {{-- Token keamanan Laravel, wajib ada di setiap form POST --}}

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                {{-- @error: tampilkan class is-invalid jika ada error validasi untuk field 'name' --}}
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" placeholder="Masukkan nama lengkap">
                {{-- old('name'): isi ulang nilai input jika form gagal validasi --}}
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="Masukkan email">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">NIK</label>
                <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                    value="{{ old('nik') }}" placeholder="Masukkan NIK">
                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Jabatan</label>
                <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror"
                    value="{{ old('jabatan') }}" placeholder="Masukkan jabatan">
                @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Departemen</label>
                <input type="text" name="departemen" class="form-control @error('departemen') is-invalid @enderror"
                    value="{{ old('departemen') }}" placeholder="Masukkan departemen">
                @error('departemen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Gaji Pokok</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="gaji_pokok" class="form-control @error('gaji_pokok') is-invalid @enderror"
                        value="{{ old('gaji_pokok') }}" placeholder="0">
                </div>
                @error('gaji_pokok') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">No. Telepon</label>
                <input type="text" name="no_telp" class="form-control"
                    value="{{ old('no_telp') }}" placeholder="Masukkan no. telepon (opsional)">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"
                    placeholder="Masukkan alamat (opsional)">{{ old('alamat') }}</textarea>
            </div>
        </div>

        {{-- Info password default untuk akun karyawan yang dibuat --}}
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-1"></i>
            Password default akun karyawan adalah <strong>karyawan123</strong>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Simpan
            </button>
            <a href="{{ route('admin.karyawan.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection
