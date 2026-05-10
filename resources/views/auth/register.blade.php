<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Gaji Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 0;
        }
        .register-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 550px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .register-title {
            color: #1a237e;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }
        .btn-register {
            background-color: #1a237e;
            color: white;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
        }
        .btn-register:hover {
            background-color: #283593;
            color: white;
        }
        .section-title {
            color: #1a237e;
            font-size: 14px;
            font-weight: bold;
            border-bottom: 2px solid #e8eaf6;
            padding-bottom: 8px;
            margin-bottom: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="register-card">
        <h4 class="register-title">Daftar Akun Karyawan</h4>

        {{-- Tampilkan semua pesan error validasi --}}
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            {{-- ===== BAGIAN 1: Akun Login ===== --}}
            <p class="section-title">Data Akun</p>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" id="email" class="form-control"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password" class="form-control"
                        placeholder="Min. 6 karakter" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control"
                        placeholder="Ulangi password" required>
                </div>
            </div>

            {{-- ===== BAGIAN 2: Data Diri Karyawan ===== --}}
            <p class="section-title">Data Diri</p>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">NIK</label>
                    <input type="text" name="nik" id="nik" class="form-control"
                        placeholder="Nomor Induk Karyawan"
                        value="{{ old('nik') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">No. Telepon</label>
                    <input type="text" name="no_telp" class="form-control"
                        placeholder="Nomor telepon aktif"
                        value="{{ old('no_telp') }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Jabatan</label>
                    <input type="text" name="jabatan" class="form-control"
                        placeholder="Contoh: Staff IT"
                        value="{{ old('jabatan') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Departemen</label>
                    <input type="text" name="departemen" class="form-control"
                        placeholder="Contoh: Teknologi Informasi"
                        value="{{ old('departemen') }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2"
                    placeholder="Alamat lengkap (opsional)">{{ old('alamat') }}</textarea>
            </div>

            <button type="submit" class="btn btn-register">Daftar</button>
        </form>

        <p class="text-center mt-3 mb-0">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color: #1a237e; font-weight: bold;">Login di sini</a>
        </p>

        {{-- Info bahwa akun perlu diapprove admin --}}
        <div class="alert alert-info mt-3 mb-0" style="font-size: 13px;">
            <i class="fas fa-info-circle"></i>
            Setelah mendaftar, akun kamu akan menunggu persetujuan dari Admin.
            Gaji pokok akan ditentukan oleh Admin.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Simpan URL endpoint AJAX
        const urlCekEmail = '{{ route("cek.email") }}';
        const urlCekNik   = '{{ route("cek.nik") }}';

        // Fungsi: tampilkan pesan error di bawah field
        function tampilError(fieldId, pesan) {
            const field = document.getElementById(fieldId);
            // Hapus pesan lama jika ada
            const pesanLama = field.parentNode.querySelector('.ajax-error');
            if (pesanLama) pesanLama.remove();

            // Buat elemen pesan error baru
            const div = document.createElement('div');
            div.className = 'ajax-error text-danger small mt-1';
            div.textContent = pesan;
            field.parentNode.appendChild(div);
            field.classList.add('is-invalid');
        }

        // Fungsi: hapus pesan error dari field
        function hapusError(fieldId) {
            const field = document.getElementById(fieldId);
            const pesanLama = field.parentNode.querySelector('.ajax-error');
            if (pesanLama) pesanLama.remove();
            field.classList.remove('is-invalid');
            field.classList.add('is-valid'); // tambah border hijau jika valid
        }

        // AJAX: cek email saat user selesai mengetik (event 'blur' = saat field kehilangan fokus)
        document.getElementById('email').addEventListener('blur', function () {
            const email = this.value.trim();
            if (!email) return; // jangan cek jika kosong

            fetch(`${urlCekEmail}?email=${encodeURIComponent(email)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.exists) {
                        tampilError('email', 'Email ini sudah terdaftar, gunakan email lain.');
                    } else {
                        hapusError('email');
                    }
                });
        });

        // AJAX: cek NIK saat user selesai mengetik
        document.getElementById('nik').addEventListener('blur', function () {
            const nik = this.value.trim();
            if (!nik) return;

            fetch(`${urlCekNik}?nik=${encodeURIComponent(nik)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.exists) {
                        tampilError('nik', 'NIK ini sudah terdaftar.');
                    } else {
                        hapusError('nik');
                    }
                });
        });

        // Cegah submit form jika masih ada error AJAX
        document.querySelector('form').addEventListener('submit', function (e) {
            const adaError = document.querySelectorAll('.ajax-error');
            if (adaError.length > 0) {
                e.preventDefault();
                alert('Harap perbaiki error pada form sebelum mendaftar.');
            }
        });
    </script>
</body>
</html>
