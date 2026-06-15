<?php

namespace App\Filament\Kasir\Resources\PembayaranPiutangs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\PembayaranPiutang;

class PembayaranPiutangsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no_kuitansi')
                    ->label('No. Kuitansi')
                    ->searchable()
                    ->sortable()
                    // --- TRIK UI/UX CETAK ---
                    // Mengubah teks No. Kuitansi menjadi link yang bisa diklik untuk mencetak
                    ->url(fn (PembayaranPiutang $record): string => route('pembayaran.cetak', $record))
                    ->openUrlInNewTab()
                    ->color('primary') // Warnanya biru agar terlihat seperti link
                    ->weight('bold'),  // Ditebalkan agar menonjol
                    
                TextColumn::make('piutang.no_invoice')
                    ->label('No. Invoice')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('piutang.konsumen.nama_konsumen')
                    ->label('Nama Konsumen')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('tanggal_bayar')
                    ->label('Tanggal Bayar')
                    ->date('d M Y')
                    ->sortable(),
                    
                TextColumn::make('nominal_bayar')
                    ->label('Nominal Bayar')
                    ->numeric(decimalPlaces: 0, decimalSeparator: ',', thousandsSeparator: '.')
                    ->prefix('Rp ')
                    ->sortable(),
                    
                TextColumn::make('metode_pembayaran')
                    ->label('Metode')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Cash' => 'success',
                        'Transfer' => 'info',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                // BAGIAN INI KITA KOSONGKAN SAJA AGAR TIDAK ERROR
            ]);
    }
}