<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Livewire\DashboardAnalytics;
use App\Livewire\Loan\CreateLoan;
use App\Livewire\Loan\LoanList;
use App\Livewire\Loan\LoanDetail;
use App\Livewire\MasterData\Index as MasterDataIndex;
use App\Livewire\Customer\Index as CustomerIndex;

Route::view('/', 'welcome');

// Kelompok Rute yang Dilindungi Otentikasi (Auth & Verified)
Route::middleware(['auth', 'verified'])->group(function () {

    // 1. Dashboard Analitik Utama
    Route::get('dashboard', DashboardAnalytics::class)->name('dashboard');

    // 2. Direktori Nasabah (Berdiri Sendiri, DI LUAR GRUP PENGAJUAN)
    Route::get('/nasabah', CustomerIndex::class)->name('nasabah.index');

    // 3. Manajemen Pengajuan Dokumen (Modul Loan)
    Route::prefix('pengajuan')->name('pengajuan.')->group(function () {
        Route::get('/daftar', LoanList::class)->name('daftar');         // pengajuan.daftar
        Route::get('/baru', CreateLoan::class)->name('baru');           // pengajuan.baru
        Route::get('/detail/{loan}', LoanDetail::class)->name('detail'); // pengajuan.detail
    });

    // 4. Modul Khusus Pusat Data Master (Hanya Super User & Admin)
    Route::middleware(['role:Super User|Admin'])->group(function () {
        Route::get('master-data', MasterDataIndex::class)->name('master-data.index');
    });

    // 5. Rute Manajemen Profil Bawaan Breeze
    Route::view('profile', 'profile')->name('profile');

    // 6. RUTE LOGOUT KUSTOM
    // Rute ini menangkap form logout dari sidebar Glassmorphism kita
    Route::post('logout', function (Request $request) {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
    
});

// Memuat rute sistem otentikasi (Login, Register, Lupa Password) dari Breeze
require __DIR__.'/auth.php';