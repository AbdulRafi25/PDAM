<?php

use App\Http\Controllers\LayananController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
Route::get('/berita', [PageController::class, 'berita'])->name('berita.index');
Route::get('/berita/{slug}', [PageController::class, 'beritaShow'])->name('berita.show');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri.index');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');

require __DIR__ . '/admin.php';
