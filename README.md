# Sistem Gaji Karyawan

Sistem manajemen gaji karyawan berbasis web yang dibangun dengan Laravel dan Inertia.js. Sistem ini memungkinkan admin untuk mengelola data karyawan, tunjangan, potongan, dan menghitung gaji secara otomatis, serta memungkinkan karyawan untuk melihat profil dan slip gaji mereka.

## Fitur Utama

### Untuk Admin:
- **Manajemen Karyawan**: Tambah, edit, hapus data karyawan
- **Manajemen Tunjangan**: Kelola berbagai jenis tunjangan karyawan
- **Manajemen Potongan**: Kelola potongan gaji (BPJS, pajak, dll.)
- **Perhitungan Gaji**: Sistem otomatis menghitung gaji pokok + tunjangan - potongan
- **Approval Karyawan**: Approve atau reject pendaftaran karyawan baru
- **Dashboard**: Lihat ringkasan data karyawan dan gaji

### Untuk Karyawan:
- **Profil**: Lihat dan update data diri
- **Ganti Password**: Ubah password akun
- **Slip Gaji**: Lihat detail gaji bulanan
- **Dashboard**: Ringkasan informasi pribadi

## Teknologi yang Digunakan

- **Backend**: Laravel 13
- **Frontend**: Inertia.js + React/Vue (Blade templates)
- **Database**: MySQL
- **Authentication**: Laravel Fortify
- **Styling**: Bootstrap 5
- **Icons**: Font Awesome

## Persyaratan Sistem

- PHP 8.1
- Composer
- Node.js & npm/pnpm
- MySQL 8.0 
- Web server (Apache/Nginx) atau PHP built-in server

### Setup Environment

```bash
cp .env.example .env
```
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_gaji_karyawan
DB_USERNAME=root
DB_PASSWORD=
```

### Generate Application Key
```bash
php artisan key:generate
```

### Setup Database
```bash
php artisan migrate
php artisan db:seed
```

### Build Assets
```bash
npm run build
# atau untuk development
npm run dev
```

### Jalankan Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## Akun Default

### Admin:
- Email: `admin@gmail.com`
- Password: `admin123`

### Karyawan (contoh):
- Email: Sesuai data yang dibuat admin
- Password: Default `karyawan123` (dapat diubah)

## Alur Kerja Sistem

### 1. Registrasi Karyawan
1. Karyawan mengisi form registrasi
2. Status akun: "pending" (menunggu approval)
3. Admin approve/reject di dashboard

### 2. Login & Authentication
1. User login dengan email & password
2. Sistem cek role (admin/karyawan)
3. Redirect ke dashboard sesuai role

### 3. Manajemen Data (Admin)
1. **Karyawan**: CRUD data karyawan
2. **Tunjangan**: Tambah/edit jenis tunjangan per karyawan
3. **Potongan**: Kelola potongan gaji
4. **Gaji**: Sistem hitung otomatis berdasarkan:
   - Gaji pokok karyawan
   - + Total tunjangan
   - - Total potongan

### 4. Akses Karyawan
1. Lihat profil & update data diri
2. Ganti password
3. Lihat slip gaji bulanan

## Struktur Database

### Tabel Utama:
- `users`: Data akun user (email, password, role, status)
- `karyawan`: Data detail karyawan (nama, NIK, jabatan, dll.)
- `tunjangan`: Data tunjangan per karyawan
- `potongan`: Data potongan per karyawan
- `gaji`: Data gaji bulanan (hasil perhitungan)

### Relasi:
- User hasOne Karyawan
- Karyawan hasMany Tunjangan
- Karyawan hasMany Potongan
- Karyawan hasMany Gaji

## Perintah Artisan

### Database
```bash
# Migrasi database
php artisan migrate

# Rollback migrasi
php artisan migrate:rollback

# Seed data
php artisan db:seed

# Fresh migrate + seed
php artisan migrate:fresh --seed
```

### Cache & Config
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize
php artisan optimize
```

### Development
```bash
# Jalankan server
php artisan serve
```