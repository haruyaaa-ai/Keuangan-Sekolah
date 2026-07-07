<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SppController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ExportController;

Route::get('/', function () {
    return view('welcome');
});

// Auth
Route::get('login', [AuthController::class,'showLogin'])->name('login');
Route::post('login', [AuthController::class,'login']);
Route::get('register', [AuthController::class,'showRegister'])->name('register');
Route::post('register', [AuthController::class,'register']);
Route::post('logout', [AuthController::class,'logout'])->name('logout');

// Google
Route::get('auth/google', [GoogleController::class,'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class,'handleGoogleCallback']);

Route::middleware(['auth'])->group(function(){
    Route::get('dashboard',[DashboardController::class,'index'])->name('dashboard');

    Route::middleware('role:siswa')->group(function(){
        Route::get('dashboard/siswa',[DashboardController::class,'student'])->name('dashboard.siswa');
        Route::get('dashboard/siswa/pembayaran/{pembayaran}', [DashboardController::class,'showPayment'])->name('dashboard.siswa.payment.show');
    });

    Route::middleware('role:admin')->group(function(){
        Route::resource('kelas', KelasController::class);
        Route::resource('spp', SppController::class);
        Route::resource('users', UsersController::class);
        Route::resource('siswa', SiswaController::class)->except(['show']);
        Route::get('export/excel',[ExportController::class,'excel'])->name('export.excel');
        Route::get('export/pdf',[ExportController::class,'pdf'])->name('export.pdf');
    });

    Route::middleware('role:admin,petugas')->group(function(){
        Route::resource('pembayaran', PembayaranController::class);
        Route::get('scanner', function(){ return view('scanner'); })->name('scanner');
        Route::get('siswa/{siswa}', [SiswaController::class,'show'])->name('siswa.show');
    });
});
