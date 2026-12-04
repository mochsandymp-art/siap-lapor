<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Models\Pengaduan;

// Halaman Utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// DASHBOARD MASYARAKAT
Route::middleware(['auth', 'role:masyarakat'])->group(function () {

    Route::get('/masyarakat', function () {

        $query = Pengaduan::where('user_id', auth()->id());

        $totalPengaduan = (clone $query)->count();

        $menunggu = (clone $query)
            ->whereIn('status', ['Baru', 'Menunggu'])
            ->count();

        $diproses = (clone $query)
            ->where('status', 'Diproses')
            ->count();

        $selesai = (clone $query)
            ->where('status', 'Selesai')
            ->count();

        $ditolak = (clone $query)
            ->where('status', 'Ditolak')
            ->count();

        $pengaduans = (clone $query)
            ->latest()
            ->take(5)
            ->get();

        return view('masyarakat.home', compact(
            'totalPengaduan',
            'menunggu',
            'diproses',
            'selesai',
            'ditolak',
            'pengaduans'
        ));

    })->name('masyarakat.home');

    // Buat Pengaduan
    Route::get('/masyarakat/pengaduan/create',
        [PengaduanController::class, 'create']
    )->name('pengaduan.create');

    Route::post('/masyarakat/pengaduan',
        [PengaduanController::class, 'store']
    )->name('pengaduan.store');

    // Riwayat Pengaduan
    Route::get('/masyarakat/pengaduan',
        [PengaduanController::class, 'index']
    )->name('masyarakat.pengaduan.index');

    // Detail Pengaduan
    Route::get('/masyarakat/pengaduan/{id}',
        [PengaduanController::class, 'show']
    )->name('masyarakat.pengaduan.show');

    // Notifikasi
    Route::get('/masyarakat/notifikasi',
        [NotificationController::class, 'index']
    )->name('masyarakat.notifikasi.index');

    Route::patch('/masyarakat/notifikasi/{id}/baca',
        [NotificationController::class, 'read']
    )->name('masyarakat.notifikasi.read');

    // Profil
    Route::get('/masyarakat/profil',
        [ProfileController::class, 'index']
    )->name('masyarakat.profil.index');

    Route::put('/masyarakat/profil',
        [ProfileController::class, 'update']
    )->name('masyarakat.profil.update');

});

// DASHBOARD ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin',
        [AdminController::class, 'dashboard']
    )->name('admin.dashboard');

    Route::get('/admin/pengaduan/{pengaduan}',
        [AdminController::class, 'show']
    )->name('admin.pengaduan.show');

    Route::put('/admin/pengaduan/{pengaduan}',
        [AdminController::class, 'update']
    )->name('admin.pengaduan.update');

});

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
