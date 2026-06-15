<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranPiutang extends Model
{
    // Mengizinkan semua kolom diisi
    protected $guarded = [];

    // Relasi: Riwayat pembayaran ini ditujukan untuk 1 tagihan Piutang
    public function piutang(): BelongsTo
    {
        return $this->belongsTo(Piutang::class);
    }

    // LOGIKA OTOMATISASI TRANSAKSI
    protected static function booted()
    {
        // Event 'created' akan otomatis berjalan SETELAH data pembayaran berhasil disimpan
        static::created(function ($pembayaran) {
            
            // 1. Ambil data piutang induknya
            $piutang = $pembayaran->piutang;

            // 2. Kurangi sisa piutang dengan nominal yang baru saja dibayar
            $piutang->sisa_piutang -= $pembayaran->nominal_bayar;

            // 3. Cek apakah hutangnya sudah lunas atau belum
            if ($piutang->sisa_piutang <= 0) {
                $piutang->status = 'Lunas';
                $piutang->sisa_piutang = 0; // Jaga-jaga agar tidak minus kalau bayarnya kelebihan
            } else {
                $piutang->status = 'Cicilan';
            }

            // 4. Simpan perubahan ke tabel piutangs
            $piutang->save();
        });
    }
}