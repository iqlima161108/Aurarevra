<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactMessageController;

/*
|--------------------------------------------------------------------------
| REDIRECT UTAMA
|--------------------------------------------------------------------------
*/
Route::get('/', function () {

    if (auth()->check()) {

        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        return redirect()->route('landing');
    }

    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| GUEST
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    // LOGIN
    Route::get('/login',
        [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login',
        [AuthController::class, 'login'])
        ->name('login.post');

    // REGISTER
    Route::get('/register',
        [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register',
        [AuthController::class, 'register'])
        ->name('register.post');
});


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile',
        [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile',
        [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile/foto',
        [ProfileController::class, 'destroyPhoto'])
        ->name('profile.photo.destroy');

    /*
    |--------------------------------------------------------------------------
    | LANDING
    |--------------------------------------------------------------------------
    */
    Route::get('/landing', function () {

        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        return view('landing');

    })->name('landing');


    /*
    |--------------------------------------------------------------------------
    | HOME
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard-check', function () {

        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        return redirect()->route('dashboard');

    })->name('home');


    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

        // Dashboard
        Route::get('/dashboard',
            [DashboardController::class, 'index'])
            ->name('dashboard');

        // Data Buku
        Route::get('/buku',
            [BukuController::class, 'index'])
            ->name('buku');

        Route::post('/buku',
            [BukuController::class, 'store'])
            ->name('buku.store');

        Route::delete('/buku/{buku}',
            [BukuController::class, 'destroy'])
            ->name('buku.destroy');

        // Data User
        Route::get('/user',
            [UserController::class, 'index'])
            ->name('user');

        Route::post('/user',
            [UserController::class, 'store'])
            ->name('user.store');

        Route::put('/user/{user}',
            [UserController::class, 'update'])
            ->name('user.update');

        Route::delete('/user/{user}',
            [UserController::class, 'destroy'])
            ->name('user.destroy');

        // Peminjaman
        Route::get('/peminjaman',
            [PeminjamanController::class, 'admin'])
            ->name('peminjaman');

        Route::post('/peminjaman/{peminjaman}/setujui',
            [PeminjamanController::class, 'approve'])
            ->name('peminjaman.approve');

        Route::post('/peminjaman/{peminjaman}/tolak',
            [PeminjamanController::class, 'reject'])
            ->name('peminjaman.reject');

        Route::post('/peminjaman/{peminjaman}/setujui-pengembalian',
            [PeminjamanController::class, 'approveReturn'])
            ->name('peminjaman.return.approve');

        Route::post('/peminjaman/{peminjaman}/tolak-pengembalian',
            [PeminjamanController::class, 'rejectReturn'])
            ->name('peminjaman.return.reject');

        Route::get('/pengembalian',
            [PeminjamanController::class, 'adminPengembalian'])
            ->name('pengembalian');

        Route::get('/denda',
            [PeminjamanController::class, 'adminDenda'])
            ->name('denda');

        Route::post('/denda/{peminjaman}/lunas',
            [PeminjamanController::class, 'lunasiDenda'])
            ->name('denda.lunas');

        Route::post('/denda/{peminjaman}/bebaskan',
            [PeminjamanController::class, 'bebaskanDenda'])
            ->name('denda.bebaskan');

        // Riwayat
        Route::get('/riwayat',
            [PeminjamanController::class, 'riwayat'])
            ->name('riwayat');

        // Statistik
        Route::get('/statistik',
            [DashboardController::class, 'statistik'])
            ->name('statistik');

        Route::get('/laporan',
            [DashboardController::class, 'adminLaporan'])
            ->name('laporan');

        Route::get('/rating',
            [RatingController::class, 'admin'])
            ->name('rating');

        Route::put('/rating/{rating}',
            [RatingController::class, 'update'])
            ->name('rating.update');

        Route::delete('/rating/{rating}',
            [RatingController::class, 'destroy'])
            ->name('rating.destroy');

        // Pesan
        Route::get('/pesan',
            [DashboardController::class, 'pesan'])
            ->name('pesan');

        Route::post('/pesan/{message}/dibaca',
            [ContactMessageController::class, 'markRead'])
            ->name('pesan.read');

        // Peraturan
        Route::get('/peraturan',
            [DashboardController::class, 'peraturan'])
            ->name('peraturan');

        Route::redirect('/pengaturan', '/admin/peraturan')
            ->name('pengaturan');
    });


    /*
    |--------------------------------------------------------------------------
    | PETUGAS
    |--------------------------------------------------------------------------
    */

    Route::prefix('petugas')->name('petugas.')->middleware('petugas')->group(function () {

        Route::get('/dashboard',
            [DashboardController::class, 'petugasIndex'])
            ->name('dashboard');

        Route::get('/buku',
            [DashboardController::class, 'petugasBuku'])
            ->name('buku');

        Route::post('/buku',
            [BukuController::class, 'store'])
            ->name('buku.store');

        Route::delete('/buku/{buku}',
            [BukuController::class, 'destroy'])
            ->name('buku.destroy');

        Route::get('/user',
            [DashboardController::class, 'petugasUser'])
            ->name('user');

        Route::get('/peminjaman',
            [PeminjamanController::class, 'petugas'])
            ->name('peminjaman');

        Route::post('/peminjaman/{peminjaman}/setujui',
            [PeminjamanController::class, 'approve'])
            ->name('peminjaman.approve');

        Route::post('/peminjaman/{peminjaman}/tolak',
            [PeminjamanController::class, 'reject'])
            ->name('peminjaman.reject');

        Route::post('/peminjaman/{peminjaman}/setujui-pengembalian',
            [PeminjamanController::class, 'approveReturn'])
            ->name('peminjaman.return.approve');

        Route::post('/peminjaman/{peminjaman}/tolak-pengembalian',
            [PeminjamanController::class, 'rejectReturn'])
            ->name('peminjaman.return.reject');

        Route::get('/pengembalian',
            [PeminjamanController::class, 'petugasPengembalian'])
            ->name('pengembalian');

        Route::get('/denda',
            [PeminjamanController::class, 'petugasDenda'])
            ->name('denda');

        Route::post('/denda/{peminjaman}/lunas',
            [PeminjamanController::class, 'lunasiDenda'])
            ->name('denda.lunas');

        Route::post('/denda/{peminjaman}/bebaskan',
            [PeminjamanController::class, 'bebaskanDenda'])
            ->name('denda.bebaskan');

        Route::get('/riwayat',
            [DashboardController::class, 'petugasRiwayat'])
            ->name('riwayat');

        Route::get('/laporan',
            [DashboardController::class, 'petugasLaporan'])
            ->name('laporan');

        Route::get('/pesan',
            [DashboardController::class, 'petugasPesan'])
            ->name('pesan');

        Route::post('/pesan/{message}/dibaca',
            [ContactMessageController::class, 'markRead'])
            ->name('pesan.read');

        Route::get('/peraturan',
            [DashboardController::class, 'petugasPeraturan'])
            ->name('peraturan');
    });


    /*
    |--------------------------------------------------------------------------
    | USER
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard',
        [DashboardController::class, 'userIndex'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | KATALOG
    |--------------------------------------------------------------------------
    */

    Route::get('/katalog-buku',
        [BukuController::class, 'katalog'])
        ->name('katalog.buku');

    Route::get('/baca-buku/{buku}',
        [BukuController::class, 'read'])
        ->name('buku.read');


    /*
    |--------------------------------------------------------------------------
    | KOLEKSI
    |--------------------------------------------------------------------------
    */

    // HALAMAN KOLEKSI
    Route::get('/koleksi',
        [KoleksiController::class, 'index'])
        ->name('koleksi.index');

    // TAMBAH KOLEKSI
    Route::post('/koleksi/tambah',
        [KoleksiController::class, 'tambah'])
        ->name('koleksi.tambah');

    // HAPUS KOLEKSI
    Route::delete('/koleksi/hapus/{id}',
        [KoleksiController::class, 'hapus'])
        ->name('koleksi.hapus');


    /*
    |--------------------------------------------------------------------------
    | TENTANG
    |--------------------------------------------------------------------------
    */

    Route::get('/tentang', function () {

        return view()->exists('user.tentang')
            ? view('user.tentang')
            : view('tentang');

    })->name('tentang');


    /*
    |--------------------------------------------------------------------------
    | KONTAK
    |--------------------------------------------------------------------------
    */

    Route::get('/kontak', function () {

        return view()->exists('user.kontak')
            ? view('user.kontak')
            : view('kontak');

    })->name('kontak');

    Route::post('/kontak',
        [ContactMessageController::class, 'store'])
        ->name('kontak.store');


    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN USER
    |--------------------------------------------------------------------------
    */

    // Halaman Pinjaman
    Route::get('/pinjaman',
        [PeminjamanController::class, 'index'])
        ->name('pinjaman');

    Route::get('/pinjaman/struk/{peminjaman}',
        [PeminjamanController::class, 'struk'])
        ->name('pinjaman.struk');

    // Simpan Pinjaman
    Route::post('/pinjaman/store',
        [PeminjamanController::class, 'store'])
        ->name('pinjaman.store');

    // Kembalikan Buku
    Route::post('/pinjaman/kembalikan/{id}',
        [PeminjamanController::class, 'kembalikan'])
        ->name('pinjaman.kembalikan');

    // Hapus Pinjaman
    Route::delete('/pinjaman/destroy/{id}',
        [PeminjamanController::class, 'destroy'])
        ->name('pinjaman.destroy');

    // Riwayat User
    Route::get('/riwayat',
        [PeminjamanController::class, 'riwayat'])
        ->name('riwayat');


    /*
    |--------------------------------------------------------------------------
    | RATING
    |--------------------------------------------------------------------------
    */

    Route::get('/rating',
        [RatingController::class, 'index'])
        ->name('rating.index');

    Route::post('/rating/{id}',
        [RatingController::class, 'store'])
        ->name('rating.store');


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout',
        [AuthController::class, 'logout'])
        ->name('logout');

});
