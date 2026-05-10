{{-- Menggunakan layout utama --}}
@extends('template.app')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold">Profil Saya</h4>
        <p class="text-muted">Lihat dan ubah data diri kamu</p>
    </div>
</div>

<div class="row">

    {{-- ===== KOLOM KIRI: Data Diri ===== --}}
    <div class="col-md-7 mb-4">
        <div class="card p-4">
            <h6 class="fw-bold mb-4"><i class="fas fa-user me-2"></i>Data Diri</h6>

            {{-- Form update data diri, dikirim ke route karyawan.profil.update --}}
            <form action="{{ route('karyawan.profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama"
                            class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama', $karyawan->nama) }}">
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">NIK</label>
                        <input type="text" name="nik"
                            class="form-control @error('nik') is-invalid @enderror"
                            value="{{ old('nik', $karyawan->nik) }}">
                        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control"
                            value="{{ old('no_telp', $karyawan->no_telp) }}"
                            placeholder="Nomor telepon aktif">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"
                            placeholder="Alamat lengkap">{{ old('alamat', $karyawan->alamat) }}</textarea>
                    </div>
                </div>

                {{-- Field jabatan dan departemen ditampilkan tapi tidak bisa diubah karyawan --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jabatan</label>
                        <input type="text" class="form-control" value="{{ $karyawan->jabatan }}" readonly
                            style="background-color: #f8f9fa;">
                        <small class="text-muted">Hanya admin yang dapat mengubah jabatan</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Departemen</label>
                        <input type="text" class="form-control" value="{{ $karyawan->departemen }}" readonly
                            style="background-color: #f8f9fa;">
                        <small class="text-muted">Hanya admin yang dapat mengubah departemen</small>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    {{-- ===== KOLOM KANAN: Ganti Password ===== --}}
    <div class="col-md-5 mb-4">
        <div class="card p-4">
            <h6 class="fw-bold mb-4"><i class="fas fa-lock me-2"></i>Ganti Password</h6>

            {{-- Form ganti password, route terpisah dari update data diri --}}
            <form action="{{ route('karyawan.profil.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Lama</label>
                    <input type="password" name="password_lama"
                        class="form-control @error('password_lama') is-invalid @enderror"
                        placeholder="Masukkan password lama">
                    @error('password_lama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Baru</label>
                    <input type="password" name="password_baru"
                        class="form-control @error('password_baru') is-invalid @enderror"
                        placeholder="Min. 6 karakter">
                    @error('password_baru') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_baru_confirmation"
                        class="form-control"
                        placeholder="Ulangi password baru">
                </div>

                <button type="submit" class="btn btn-warning w-100">
                    <i class="fas fa-key me-1"></i> Ganti Password
                </button>
            </form>
        </div>

        {{-- Info gaji pokok (readonly, hanya tampil) --}}
        <div class="card p-4 mt-3" style="background-color: #e8eaf6;">
            <h6 class="fw-bold mb-3"><i class="fas fa-money-bill me-2"></i>Info Gaji</h6>
            <table class="table table-borderless table-sm mb-0">
                <tr>
                    <td class="text-muted">Gaji Pokok</td>
                    <td class="fw-bold">Rp {{ number_format($karyawan->gaji_pokok, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Jabatan</td>
                    <td>{{ $karyawan->jabatan }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Departemen</td>
                    <td>{{ $karyawan->departemen }}</td>
                </tr>
            </table>
        </div>
    </div>

</div>
@endsection
