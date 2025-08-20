<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\language\LanguageController;
use App\Http\Controllers\pages\HomePage;
use App\Http\Controllers\pages\Page2;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;

// Main Page Route
Route::get('/page-2', [Page2::class, 'index'])->name('pages-page-2');

// locale
Route::get('/lang/{locale}', [LanguageController::class, 'swap']);
Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');

// authentication
Route::get('/login', [LoginBasic::class, 'index'])->name('login');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');

Route::post('/loginproses', [LoginBasic::class, 'loginproses'])->name('loginproses');
Route::post('/logout', [LoginBasic::class, 'logout'])->name('logout');
Route::post('/upload-photo', [HomePage::class, 'upload'])->name('upload.photo');




Route::middleware(['auth'])->group(function () {

  Route::get('/', [HomePage::class, 'index'])->name('pages-home');
  Route::get('/kedua', [HomePage::class, 'kedua'])->name('kedua');
  Route::get('/ketiga', [HomePage::class, 'ketiga'])->name('ketiga');
  Route::get('/keempat', [HomePage::class, 'keempat'])->name('keempat');
  Route::get('/kelima', [HomePage::class, 'kelima'])->name('kelima');
  Route::get('/tabel', [HomePage::class, 'tabel'])->name('tabel');
  Route::get('/absen/data', [HomePage::class, 'getAbsenData'])->name('absen.data');
  Route::get('/scanner', [HomePage::class, 'scanner'])->name('scanner');
  Route::post('/hasilscan', [HomePage::class, 'hasilscan'])->name('hasilscan');
  Route::get('/detail/{uuid}', [HomePage::class, 'detail'])->name('detail');
  Route::get('/diambil/{uuid}', [HomePage::class, 'diambil'])->name('diambil');
});
