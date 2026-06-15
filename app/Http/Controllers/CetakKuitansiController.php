<?php

namespace App\Http\Controllers;

use App\Models\PembayaranPiutang;
use Illuminate\Http\Request;

class CetakKuitansiController extends Controller
{
    public function cetak(PembayaranPiutang $pembayaran)
    {
        // Memuat relasi agar data piutang dan konsumen ikut terbaca
        $pembayaran->load('piutang.konsumen');

        return view('cetak.kuitansi', compact('pembayaran'));
    }
}