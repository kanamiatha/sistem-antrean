<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganAntreanController;
use App\Http\Controllers\AdminAntreanController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\DisplayController;


/*
|--------------------------------------------------------------------------
| HALAMAN PELANGGAN
|--------------------------------------------------------------------------
*/

Route::get('/', [
    PelangganAntreanController::class,
    'index'
])->name('pelanggan.form');

Route::post('/ambil-antrean', [
    PelangganAntreanController::class,
    'store'
])->name('pelanggan.store');

Route::get('/tiket/{antrean}', [
    PelangganAntreanController::class,
    'tiket'
])->name('pelanggan.tiket');

Route::get('/status/{antrean}', [
    PelangganAntreanController::class,
    'status'
])->name('pelanggan.status');


/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [
    AdminLoginController::class,
    'showLogin'
])->name('admin.login');

Route::post('/admin/login', [
    AdminLoginController::class,
    'login'
])->name('admin.login.process');


/*
|--------------------------------------------------------------------------
| FALLBACK LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');


/*
|--------------------------------------------------------------------------
| HALAMAN ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin', [
        AdminAntreanController::class,
        'index'
    ])->name('admin.dashboard');


    /*
    |--------------------------------------------------------------------------
    | ANTREAN A / B / C
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/antrean/{kode}', [
        AdminAntreanController::class,
        'layanan'
    ])
    ->where('kode', '[ABCabc]')
    ->name('admin.antrean.layanan');


    /*
    |--------------------------------------------------------------------------
    | PANGGIL ANTREAN BERIKUTNYA
    |--------------------------------------------------------------------------
    */

    Route::post('/admin/antrean/{kode}/panggil-berikutnya', [
        AdminAntreanController::class,
        'panggilBerikutnya'
    ])
    ->where('kode', '[ABCabc]')
    ->name('admin.antrean.panggil-berikutnya');


    /*
    |--------------------------------------------------------------------------
    | PANGGIL ULANG ANTREAN
    |--------------------------------------------------------------------------
    */

    Route::post('/admin/antrean/{antrean}/panggil-ulang', [
        AdminAntreanController::class,
        'panggilUlang'
    ])->name('admin.antrean.panggil-ulang');


    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS ANTREAN
    |--------------------------------------------------------------------------
    */

    Route::patch('/admin/antrean/{antrean}/status', [
        AdminAntreanController::class,
        'updateStatus'
    ])->name('admin.antrean.status');


    /*
    |--------------------------------------------------------------------------
    | RIWAYAT
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/riwayat', [
        AdminAntreanController::class,
        'riwayat'
    ])->name('admin.riwayat');

    Route::get('/admin/riwayat/export', [
        AdminAntreanController::class,
        'exportRiwayat'
    ])->name('admin.riwayat.export');

    Route::get('/admin/riwayat/hapus', [
        AdminAntreanController::class,
        'formHapus'
    ])->name('admin.riwayat.form-hapus');

    Route::post('/admin/riwayat/hapus', [
        AdminAntreanController::class,
        'hapusRiwayat'
    ])->name('admin.riwayat.hapus');


    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/laporan', [
        AdminAntreanController::class,
        'laporan'
    ])->name('admin.laporan');

    Route::get('/admin/laporan/export', [
        AdminAntreanController::class,
        'exportLaporan'
    ])->name('admin.laporan.export');


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/admin/logout', [
        AdminLoginController::class,
        'logout'
    ])->name('admin.logout');
});


/*
|--------------------------------------------------------------------------
| DISPLAY
|--------------------------------------------------------------------------
*/

Route::get('/display', [
    DisplayController::class,
    'index'
])->name('display.index');

Route::get('/display/data', [
    DisplayController::class,
    'data'
])->name('display.data');