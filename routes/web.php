<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CetakKuitansiController;
use App\Http\Controllers\CetakTagihanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/kasir/pembayaran/{pembayaran}/cetak', [CetakKuitansiController::class, 'cetak'])
    ->name('pembayaran.cetak');

Route::get('/kasir/piutang/{piutang}/cetak-tagihan', [CetakTagihanController::class, 'cetak'])
    ->name('piutang.cetak-tagihan');