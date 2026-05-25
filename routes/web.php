<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\FavoritController;
use App\Http\Controllers\Petugas\AuthController as PetugasAuthController;
use App\Http\Controllers\Petugas\PetugasController;

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BukuController as AdminBukuController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\OperasionalController;

// ── Halaman utama ──────────────────────────────────────────
Route::get('/landing', function () {
    $buku = \App\Models\Buku::take(4)->get();
    return view('landing', compact('buku'));
});

// ── Auth ───────────────────────────────────────────────────
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::get('/petugas/login', [PetugasAuthController::class, 'showLogin'])->name('petugas.login');
Route::post('/petugas/login', [PetugasAuthController::class, 'login'])->name('petugas.login.post');
Route::post('/petugas/logout', [PetugasAuthController::class, 'logout'])->name('petugas.logout');
Route::get('/petugas', fn() => redirect()->route('petugas.dashboard'));

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// ── Publik (tanpa login) ────────────────────────────────────
Route::get('/buku/{slug}', [BukuController::class, 'detail'])->name('detailbuku');

// ── Wajib login ────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [BukuController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/foto', [ProfileController::class, 'destroyFoto'])->name('profile.foto.destroy');
    Route::get('/profile/cetak-bukti/{id}', [ProfileController::class, 'cetakBukti'])->name('profile.cetak-bukti');
    Route::patch('/profile/ajukan-pengembalian/{peminjaman}', [ProfileController::class, 'ajukanPengembalian'])->name('profile.ajukan-pengembalian');

    // Peminjaman
    Route::get('/peminjaman/{slug}', [PeminjamanController::class, 'create'])->name('peminjaman');
    Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/riwayat-pinjam', [PeminjamanController::class, 'riwayat'])->name('peminjaman.riwayat');

    // Ulasan
    Route::get('/ulasan/{peminjaman_id}', [UlasanController::class, 'create'])->name('ulasan.create');
    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
 
    // Favorit
    Route::post('/favorit/toggle/{id}', [FavoritController::class, 'toggle'])->name('favorit.toggle');
    Route::delete('/favorit/{id}', [FavoritController::class, 'hapus'])->name('favorit.hapus');
});

Route::prefix('petugas')->name('petugas.')->middleware('auth.petugas')->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
    Route::get('/buku', [PetugasController::class, 'buku'])->name('buku.index');
    Route::get('/buku/create', [PetugasController::class, 'createBuku'])->name('buku.create');
    Route::post('/buku', [PetugasController::class, 'storeBuku'])->name('buku.store');
    Route::get('/buku/{buku}/edit', [PetugasController::class, 'editBuku'])->name('buku.edit');
    Route::put('/buku/{buku}', [PetugasController::class, 'updateBuku'])->name('buku.update');
    Route::delete('/buku/{buku}', [PetugasController::class, 'destroyBuku'])->name('buku.destroy');

    Route::get('/peminjaman', [PetugasController::class, 'peminjaman'])->name('peminjaman.index');
    Route::get('/peminjaman/{peminjaman}/cetak-bukti', [PetugasController::class, 'cetakBukti'])->name('peminjaman.cetak-bukti');
    Route::patch('/peminjaman/{peminjaman}/setujui', [PetugasController::class, 'setujui'])->name('peminjaman.setujui');
    Route::patch('/peminjaman/{peminjaman}/tolak', [PetugasController::class, 'tolak'])->name('peminjaman.tolak');

    Route::get('/pengembalian', [PetugasController::class, 'pengembalian'])->name('pengembalian.index');
    Route::get('/pengembalian/{peminjaman}/cetak-bukti', [PetugasController::class, 'cetakBukti'])->name('pengembalian.cetak-bukti');
    Route::patch('/pengembalian/{peminjaman}/kembalikan', [PetugasController::class, 'kembalikan'])->name('pengembalian.kembalikan');

    Route::get('/profile', [PetugasController::class, 'profile'])->name('profile');
    Route::put('/profile', [PetugasController::class, 'updateProfile'])->name('profile.update');
    Route::get('/laporan', [PetugasController::class, 'laporan'])->name('laporan');
});

// ── Admin ──────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    // Auth (unauthenticated)
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');

    // Protected routes
    Route::middleware('auth.admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Kelola Buku
        Route::resource('buku', AdminBukuController::class)->except(['show'])->names([
            'index'   => 'buku.index',
            'create'  => 'buku.create',
            'store'   => 'buku.store',
            'edit'    => 'buku.edit',
            'update'  => 'buku.update',
            'destroy' => 'buku.destroy',
            ]);

        // Kelola Kategori
        Route::resource('kategori', KategoriController::class)->except(['show'])->names([
            'index'   => 'kategori.index',
            'create'  => 'kategori.create',
            'store'   => 'kategori.store',
            'edit'    => 'kategori.edit',
            'update'  => 'kategori.update',
            'destroy' => 'kategori.destroy',
        ]);

        // Operasional admin
        Route::get('/peminjaman', [OperasionalController::class, 'peminjaman'])->name('peminjaman.index');
        Route::get('/peminjaman/{peminjaman}/cetak-bukti', [OperasionalController::class, 'cetakBukti'])->name('peminjaman.cetak-bukti');
        Route::patch('/peminjaman/{peminjaman}/setujui', [OperasionalController::class, 'setujui'])->name('peminjaman.setujui');
        Route::patch('/peminjaman/{peminjaman}/tolak', [OperasionalController::class, 'tolak'])->name('peminjaman.tolak');

        Route::get('/pengembalian', [OperasionalController::class, 'pengembalian'])->name('pengembalian.index');
        Route::get('/pengembalian/{peminjaman}/cetak-bukti', [OperasionalController::class, 'cetakBukti'])->name('pengembalian.cetak-bukti');
        Route::patch('/pengembalian/{peminjaman}/kembalikan', [OperasionalController::class, 'kembalikan'])->name('pengembalian.kembalikan');

        Route::get('/ulasan', [OperasionalController::class, 'ulasan'])->name('ulasan.index');
        Route::delete('/ulasan/{ulasan}', [OperasionalController::class, 'destroyUlasan'])->name('ulasan.destroy');
        Route::get('/pengguna', [OperasionalController::class, 'pengguna'])->name('pengguna.index');
        Route::patch('/pengguna/{pengguna}/status', [OperasionalController::class, 'updateStatusPengguna'])->name('pengguna.status');
        Route::delete('/pengguna/{pengguna}', [OperasionalController::class, 'destroyPengguna'])->name('pengguna.destroy');
        Route::get('/petugas', [OperasionalController::class, 'petugas'])->name('petugas.index');
        Route::get('/petugas/create', [OperasionalController::class, 'createPetugas'])->name('petugas.create');
        Route::post('/petugas', [OperasionalController::class, 'storePetugas'])->name('petugas.store');
        Route::delete('/petugas/{petugas}', [OperasionalController::class, 'destroyPetugas'])->name('petugas.destroy');
        Route::get('/profile', [OperasionalController::class, 'profile'])->name('profile');
        Route::put('/profile', [OperasionalController::class, 'updateProfile'])->name('profile.update');
        Route::delete('/profile/foto', [OperasionalController::class, 'destroyProfileFoto'])->name('profile.foto.destroy');
        Route::get('/laporan', [OperasionalController::class, 'laporan'])->name('laporan');
    });
});
    
// Redirect root ke login admin
Route::get('/', fn() => redirect()->route('admin.login'));
