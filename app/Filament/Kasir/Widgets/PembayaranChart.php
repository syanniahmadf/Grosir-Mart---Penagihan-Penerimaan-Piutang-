<?php

namespace App\Filament\Kasir\Widgets;

use App\Models\PembayaranPiutang;
use Filament\Widgets\ChartWidget;

class PembayaranChart extends ChartWidget
{
    // KITA HAPUS KATA 'static' DI SINI
    protected ?string $heading = 'Grafik Pemasukan Piutang (Tahun Ini)';

    // Mengatur urutan agar tampil di bawah StatsOverview
    protected static ?int $sort = 2;

    // Membuat grafiknya memanjang penuh (full width) agar lebih lega dilihat
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $dataPembayaran = [];
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

        // Looping untuk mencari total pembayaran per bulan di tahun ini
        for ($m = 1; $m <= 12; $m++) {
            $totalPerBulan = PembayaranPiutang::whereYear('tanggal_bayar', date('Y'))
                ->whereMonth('tanggal_bayar', $m)
                ->sum('nominal_bayar');

            $dataPembayaran[] = $totalPerBulan;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Uang Masuk (Rp)',
                    'data' => $dataPembayaran,
                    'backgroundColor' => '#f59e0b', // Warna oranye keemasan (amber) agar elegan
                    'borderColor' => '#d97706',
                    'borderRadius' => 4, // Membuat ujung batang melengkung halus
                ],
            ],
            'labels' => $bulan,
        ];
    }

    protected function getType(): string
    {
        return 'bar'; 
    }
}