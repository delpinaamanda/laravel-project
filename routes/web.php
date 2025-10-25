<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ChangePasswordController,
    HomeController,
    InfoUserController,
    RegisterController,
    ResetController,
    SessionsController,
    RiwayatController,
    AbsensiController
};
use App\Models\Riwayat;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===============================
// ROUTE KHUSUS USER YANG LOGIN
// ===============================
Route::middleware(['auth'])->group(function () {

    // DASHBOARD UTAMA
    Route::get('/', [HomeController::class, 'home'])->name('home');
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::get('/absensi', fn() => view('absensi'))->name('absensi');
    Route::get('/profile', fn() => view('profile'))->name('profile');
    Route::get('/rtl', fn() => view('rtl'))->name('rtl');
    // Route::get('/tables', fn() => view('tables'))->name('tables');

    // LOGOUT
    Route::get('/logout', [SessionsController::class, 'destroy'])->name('logout');

    // USER PROFILE
    Route::get('/user-profile', [InfoUserController::class, 'create'])->name('user-profile');
    Route::post('/user-profile', [InfoUserController::class, 'store']);

    // ===============================
    // CRUD PEGAWAI & RIWAYAT ABSENSI
    // ===============================

    // Gunakan resource agar otomatis generate route CRUD standar
    Route::resource('pegawai', RiwayatController::class);


    Route::get('/pegawai/{id}', [RiwayatController::class, 'show'])->name('pegawai.show');

    // Route lama diarahkan ke index pegawai
    Route::get('/user-management', function () {
        return redirect()->route('pegawai.index');
    })->name('user-management');
});

    

    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');



// ===============================
// ROUTE UNTUK USER BELUM LOGIN
// ===============================
Route::middleware(['guest'])->group(function () {

    // REGISTER
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    // LOGIN
    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/session', [SessionsController::class, 'store']);

    // RESET PASSWORD
    Route::get('/login/forgot-password', [ResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [ResetController::class, 'sendEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetController::class, 'resetPass'])->name('password.reset');
    Route::post('/reset-password', [ChangePasswordController::class, 'changePassword'])->name('password.update');
});



