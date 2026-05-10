<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\GajiController;
use App\Http\Controllers\Karyawan\DashboardController as KaryawanDashboard;
use App\Http\Controllers\Karyawan\ProfilController as KaryawanProfil;

// Redirect halaman utama
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('karyawan.dashboard');
    }
    return redirect()->route('login');
});

// Routes Auth (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Route AJAX untuk cek ketersediaan email dan NIK saat register
// Tidak perlu login, bisa diakses siapa saja
Route::get('/cek-email', [AuthController::class, 'cekEmail'])->name('cek.email');
Route::get('/cek-nik', [AuthController::class, 'cekNik'])->name('cek.nik');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('/karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
    Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::get('/karyawan/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
    Route::put('/karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');
    Route::get('/karyawan/pending', [KaryawanController::class, 'pending'])->name('karyawan.pending');
    Route::put('/karyawan/{user}/approve', [KaryawanController::class, 'approve'])->name('karyawan.approve');
    Route::put('/karyawan/{user}/reject', [KaryawanController::class, 'reject'])->name('karyawan.reject');
    // Route AJAX: ambil data karyawan by ID, mengembalikan JSON
    Route::get('/karyawan/{karyawan}/data', [KaryawanController::class, 'getData'])->name('karyawan.data');
    Route::get('/gaji', [GajiController::class, 'index'])->name('gaji.index');
    Route::get('/gaji/create', [GajiController::class, 'create'])->name('gaji.create');
    Route::post('/gaji', [GajiController::class, 'store'])->name('gaji.store');
    Route::get('/gaji/{gaji}', [GajiController::class, 'show'])->name('gaji.show');
    Route::delete('/gaji/{gaji}', [GajiController::class, 'destroy'])->name('gaji.destroy');
});

// Routes Karyawan
Route::middleware(['auth', 'role:karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [KaryawanDashboard::class, 'index'])->name('dashboard');
    Route::get('/slip-gaji/{gaji}', [KaryawanDashboard::class, 'slipGaji'])->name('slip-gaji');
    Route::get('/profil', [KaryawanProfil::class, 'index'])->name('profil');
    Route::put('/profil', [KaryawanProfil::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [KaryawanProfil::class, 'updatePassword'])->name('profil.password');
});