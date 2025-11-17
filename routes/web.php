<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');  // halaman beranda
})->name('home');

Route::get('/produk', [ProductController::class, 'index'])->name('produk');

Route::get('/produk/{id}', [ProductController::class, 'show'])->name('produk.show');

Route::get('/tentang', function(){
    return view('tentang');
})->name('tentang');
