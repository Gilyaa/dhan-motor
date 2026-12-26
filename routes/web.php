<?php

use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PimpinanDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadAdminController;
use App\Http\Controllers\SimulasiKreditController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/mobil/{mobil}', [HomeController::class, 'show'])->name('public.mobil.show');

Route::middleware('throttle:public-leads')->post('/mobil/{mobil}/minat', [LeadController::class, 'store'])->name('public.lead.store');
Route::middleware('throttle:public-simulasi')->post('/mobil/{mobil}/simulasi-kredit', [SimulasiKreditController::class, 'hitung'])->name('public.simulasi.kredit');

Route::redirect('/simulasi-cicilan', '/#daftar-mobil')->name('simulasi.index');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user->role === Role::ADMIN) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === Role::PIMPINAN) {
            return redirect()->route('pimpinan.dashboard');
        }

        abort(403, 'Role tidak dikenali.');
    })->name('dashboard');

 
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:'.Role::ADMIN])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::delete('/mobil-gambar/{id}', [MobilController::class, 'hapusGambar'])->name('mobil.gambar.hapus');
        Route::delete('/mobil-gambar', [MobilController::class, 'hapusBanyakGambar'])->name('mobil.gambar.hapusBanyak');

        Route::resource('mobil', MobilController::class);
        Route::resource('pelanggan', PelangganController::class);
        Route::resource('penjualan', PenjualanController::class);

        Route::get('/lead', [LeadAdminController::class, 'index'])->name('lead.index');
        Route::get('/lead/{lead}', [LeadAdminController::class, 'show'])->name('lead.show');
        Route::patch('/lead/{lead}/status', [LeadAdminController::class, 'updateStatus'])->name('lead.status');
        Route::post('/lead/{lead}/convert', [LeadAdminController::class, 'convertToPelanggan'])->name('lead.convert');
    });

    /*
    |--------------------------------------------------------------------------
    | Pimpinan Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:'.Role::PIMPINAN])->prefix('pimpinan')->name('pimpinan.')->group(function () {
        Route::get('/dashboard', [PimpinanDashboardController::class, 'index'])->name('dashboard');

        Route::get('/mobil', [MobilController::class, 'index'])->name('mobil.index');
        Route::get('/mobil/{mobil}', [MobilController::class, 'show'])->name('mobil.show');

        Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
        Route::get('/pelanggan/{pelanggan}', [PelangganController::class, 'show'])->name('pelanggan.show');

        Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
        Route::get('/penjualan/{penjualan}', [PenjualanController::class, 'show'])->name('penjualan.show');

        Route::get('/lead', [LeadAdminController::class, 'index'])->name('lead.index');
        Route::get('/lead/{lead}', [LeadAdminController::class, 'show'])->name('lead.show');

        Route::get('/laporan/pdf', [PimpinanDashboardController::class, 'exportPdf'])->name('laporan.pdf');
        Route::get('/laporan/csv', [PimpinanDashboardController::class, 'exportCsv'])->name('laporan.csv');
    });
});

require __DIR__ . '/auth.php';
