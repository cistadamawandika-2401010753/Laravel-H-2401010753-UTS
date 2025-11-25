<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PesanController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return view('about');
});


Route::get('/produk',[ProductController::class,'index'])->name('listProduk');

Route::get('/pesan', [PesanController::class, 'index'])->name('pesan.index');
Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store');
