<?php

use Illuminate\Support\Facades\Route;

// Redirect ke login kalau buka root URL
Route::get('/', fn() => redirect('/login'));

// Halaman utama
Route::get('/login', fn() => view('login'));
Route::get('/dashboard', fn() => view('dashboard'));

// Barang
Route::get('/barang', fn() => view('barang.index'));
Route::get('/barang/create', fn() => view('barang.create'));
Route::get('/barang/edit/{id}', fn($id) => view('barang.edit'));

// Pembelian
Route::get('/pembelian', fn() => view('pembelian.index'));
Route::get('/pembelian/create', fn() => view('pembelian.create'));
Route::get('/pembelian/detail/{id}', fn($id) => view('pembelian.detail'));

// User
Route::get('/user', fn() => view('user.index'));
Route::get('/user/create', fn() => view('user.create'));
Route::get('/user/edit/{id}', fn($id) => view('user.edit'));
