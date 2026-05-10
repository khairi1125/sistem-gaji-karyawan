{{-- Menggunakan layout utama dari resources/views/template/app.blade.php --}}
@extends('template.app')

@section('content')

{{-- Judul halaman, menampilkan nama karyawan yang sedang diedit --}}
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold">Edit Karyawan</h4>
        <p class="text-muted">Ubah data karyawan {{ $karyawan->nama }}</p>
    </div>
</div>

<div class="card p-4">
    {{-- Form dikirim ke route admin.karyawan.update dengan method PUT --}}
    <form action="{{ route('admin.karyawan.update', $karyawan->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- HTML form tidak support PUT, jadi Laravel pakai field tersembunyi ini --}}

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                {{-- old('nama', $karyawan->nama): pakai nilai lama jika ada error, atau nilai dari database --}}
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                    value="{{ old('nama', $karyawan->nama) }}" placeholder="Masukkan nama lengkap">
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Email</label>
                {{-- Email diambil dari relasi user --}}
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $karyawan->user->email) }}" placeholder="Masukkan email">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">NIK</label>
                <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                    value="{{ old('nik', $karyawan->nik) }}" placeholder="Masukkan NIK">
                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Jabatan</label>
                <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror"
                    value="{{ old('jabatan', $karyawan->jabatan) }}" placeholder="Masukkan jabatan">
                @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Departemen</label>
                <input type="text" name="departemen" class="form-control @error('departemen') is-invalid @enderror"
                    value="{{ old('departemen', $karyawan->departemen) }}" placeholder="Masukkan departemen">
                @error('departemen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Gaji Pokok</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="gaji_pokok" class="form-control @error('gaji_pokok') is-invalid @enderror"
                        value="{{ old('gaji_pokok', $karyawan->gaji_pokok) }}" placeholder="0">
                </div>
                @error('gaji_pokok') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">No. Telepon</label>
                <input type="text" name="no_telp" class="form-control"
                    value="{{ old('no_telp', $karyawan->no_telp) }}" placeholder="Masukkan no. telepon (opsional)">
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"
                    placeholder="Masukkan alamat (opsional)">{{ old('alamat', $karyawan->alamat) }}</textarea>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Update
            </button>
            <a href="{{ route('admin.karyawan.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection
