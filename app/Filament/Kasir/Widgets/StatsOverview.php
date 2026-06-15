<?php

namespace App\Filament\Kasir\Widgets;

use App\Models\Konsumen;
use App\Models\Piutang;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    // Mengatur agar widget ini muncul di urutan paling atas dashboard
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Menghitung uang yang belum dibayar oleh semua konsumen
        $totalSisaPiutang = Piutang::sum('sisa_piutang');
        
        // Menghitung total nilai transaksi piutang yang pernah terjadi
        $totalKeseluruhan = Piutang::sum('total_piutang');

        return [
            // Kotak 1: Menampilkan jumlah pelanggan
            Stat::make('Total Konsumen', Konsumen::count())
                ->description('Jumlah pelanggan terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            // Kotak 2: Menampilkan total seluruh nilai transaksi piutang
            Stat::make('Total Keseluruhan Piutang', 'Rp ' . number_format($totalKeseluruhan, 0, ',', '.'))
                ->description('Total akumulasi hutang tercatat')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),

            // Kotak 3: Menampilkan sisa hutang yang belum dibayar (Sangat penting untuk Kasir)
            Stat::make('Total Sisa Piutang', 'Rp ' . number_format($totalSisaPiutang, 0, ',', '.'))
                ->description('Uang yang belum tertagih')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),
        ];
    }
}