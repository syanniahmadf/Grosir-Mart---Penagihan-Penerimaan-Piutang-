<?php

namespace App\Filament\Kasir\Resources\Piutangs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PiutangsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('konsumen.nama_konsumen')
                    ->label('Nama Konsumen')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('no_invoice')
                    ->label('Nomor Invoice')
                    ->searchable()
                    // Trik UI/UX: Klik Nomor Invoice untuk Cetak Surat Tagihan
                    ->url(fn (\App\Models\Piutang $record): string => route('piutang.cetak-tagihan', $record))
                    ->openUrlInNewTab()
                    ->color('primary')
                    ->weight('bold'),
                    
                TextColumn::make('total_piutang')
                    ->label('Total Piutang')
                    ->numeric(decimalPlaces: 0, decimalSeparator: ',', thousandsSeparator: '.')
                    ->prefix('Rp ')
                    ->sortable(),
                    
                TextColumn::make('sisa_piutang')
                    ->label('Sisa Piutang')
                    ->numeric(decimalPlaces: 0, decimalSeparator: ',', thousandsSeparator: '.')
                    ->prefix('Rp ')
                    ->sortable(),
                    
                TextColumn::make('tanggal_jatuh_tempo')
                    ->label('Jatuh Tempo')
                    ->date('d M Y')
                    ->sortable(),
                    
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Belum Lunas' => 'danger',
                        'Cicilan' => 'warning',
                        'Lunas' => 'success',
                    }),
            ])
            ->filters([
                // 
            ]);
            // Bagian ->actions() KITA HAPUS SAJA
    }
}