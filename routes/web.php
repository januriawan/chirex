<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChirexController;
use Illuminate\Support\Facades\Route;

Route::post('/login.php', [AdminController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout.php', [AdminController::class, 'logout']);
Route::post('/kirim_form.php', [ChirexController::class, 'contact'])->middleware('throttle:5,1');
Route::post('/modul/{section}/aksi_{script}.php', [AdminController::class, 'save'])
    ->where('section', 'admin|gejala|penyakit|pengetahuan|post');
Route::match(['GET', 'POST'], '/index.php', [ChirexController::class, 'page']);
Route::match(['GET', 'POST'], '/{section?}/{action?}/{record?}', [ChirexController::class, 'page'])
    ->where([
        'section' => 'admin|bantuan|diagnosa|formlogin|gejala|harga|keterangan|password|pengetahuan|penyakit|post|riwayat|riwayat-detail|tentang',
        'action' => '[a-zA-Z0-9_-]+',
    ]);
