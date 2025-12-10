<?php

use App\Models\Laporan;
use App\Models\Masyarakat;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\LaporanUserController;

// Route::get('/', function () {
//     return view('back.index',['masyarakat' => Masyarakat::all()]);
// });

Route::get('/', function () {
    return view('landing');
})->middleware('guest');

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('can:isPegawai')->group(function () {
        Route::middleware('can:isAdmin')->group(function (){
            Route::resource('/back/petugas', PetugasController::class);
            Route::resource('/back/kategori', KategoriController::class);
        });

        Route::get('/back/dashboard', function () {
            $pending = Laporan::where('status', 'Pending')->count();
            $proses = Laporan::where('status', 'Proses')->count();
            $selesai = Laporan::where('status', 'Selesai')->count();
            $totalMasyarakat = Masyarakat::count();

            return view('back.dashboard', compact('pending', 'proses', 'selesai', 'totalMasyarakat'));
        })->name('dashboard');
        
        Route::resource('/back/masyarakat', MasyarakatController::class);
        Route::get('/back/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/back/laporan/{id}', [LaporanController::class, 'show'])->name('laporan.show');
        Route::post('/back/laporan/{id}/tanggapi', [LaporanController::class, 'tanggapi'])->name('laporan.tanggapi');
    });

    Route::middleware('can:isMasyarakat')->group(function () {
        Route::get('/lapor', [LaporanUserController::class, 'index']);
        Route::post('/lapor', [LaporanUserController::class, 'store'])->name('lapor.store');
        Route::get('/laporan-saya', [LaporanUserController::class, 'mine'])->name('laporansaya.index');
        Route::get('/laporan-saya/{id}', [LaporanUserController::class, 'show'])->name('laporansaya.show');
        Route::post('/laporan-saya/{id}', [LaporanUserController::class, 'balas'])->name('laporansaya.store');
    });
});

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registered']);
    Route::post('/login', [AuthController::class, 'authenticated']);
});
