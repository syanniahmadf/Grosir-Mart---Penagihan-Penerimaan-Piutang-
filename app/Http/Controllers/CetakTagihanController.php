<?php

namespace App\Http\Controllers;

use App\Models\Piutang;
use Illuminate\Http\Request;

class CetakTagihanController extends Controller
{
    public function cetak(Piutang $piutang)
    {
        // Memuat relasi konsumen agar namanya bisa ditampilkan
        $piutang->load('konsumen');

        return view('cetak.tagihan', compact('piutang'));
    }
}