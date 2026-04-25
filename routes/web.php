<?php
use App\Http\Controllers\KependudukanController;
use App\Http\Controllers\AgamaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PekerjaanController;

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/login'));

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // PROTECTED
    Route::resource('kependudukan', KependudukanController::class);
    Route::resource('agama', AgamaController::class);
    Route::resource('pekerjaan', PekerjaanController::class);

});

