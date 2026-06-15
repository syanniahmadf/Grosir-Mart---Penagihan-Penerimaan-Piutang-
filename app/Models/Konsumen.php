<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konsumen extends Model
{
    // Mengizinkan semua kolom diisi
    protected $guarded = [];

    // Relasi: 1 Konsumen memiliki banyak data Piutang
    public function piutangs(): HasMany
    {
        return $this->hasMany(Piutang::class);
    }
}