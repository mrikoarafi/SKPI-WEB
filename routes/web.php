<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;


// Rute autentikasi (login, register, dll)
Auth::routes();

// Rute default
Route::get('/', function () {
    return redirect()->route('login');
});

// Grup middleware untuk yang sudah login
Route::group(['middleware' => ['auth', 'checklevel:Admin,Dosen,Mahasiswa']], function() {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    
    Route::resource('url-mahasiswa', MahasiswaController::class);
    Route::get('url-mahasiswa/destroy/{id}', [MahasiswaController::class, 'destroy'])
        ->name('url-mahasiswa.destroy');
    
    Route::resource('url-dosen', DosenController::class);
    Route::get('url-dosen/destroy/{id}', [DosenController::class, 'destroy'])
        ->name('url-dosen.destroy');
});