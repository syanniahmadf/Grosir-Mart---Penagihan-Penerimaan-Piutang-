<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Piutang extends Model
{
    // Mengizinkan semua kolom diisi
    protected $guarded = [];

    // Relasi: Piutang ini milik 1 Konsumen
    public function konsumen(): BelongsTo
    {
        return $this->belongsTo(Konsumen::class);
    }

    // Relasi: 1 data Piutang punya banyak riwayat Pembayaran Piutang
    public function pembayaranPiutangs(): HasMany
    {
        return $this->hasMany(PembayaranPiutang::class);
    }
}