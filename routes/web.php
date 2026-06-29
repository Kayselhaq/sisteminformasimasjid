<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home']);

Route::get('/profil', [PageController::class, 'profil']);

Route::get('/kegiatan', [PageController::class, 'kegiatan']);
Route::get('/kegiatan/kategori/{kategori}', [PageController::class, 'kegiatanKategori']);
Route::get('/kegiatan/{id}', [PageController::class, 'detailKegiatan']);

Route::get('/pengumuman', [PageController::class, 'pengumuman']);
Route::get('/pengumuman/{id}', [PageController::class, 'detailPengumuman']);

Route::get('/keuangan', [PageController::class, 'keuangan']);

Route::get('/galeri', [PageController::class, 'galeri']);

Route::get('/donasi', [PageController::class, 'donasi']);

Route::get('/export-keuangan', [PageController::class, 'exportKeuangan']);