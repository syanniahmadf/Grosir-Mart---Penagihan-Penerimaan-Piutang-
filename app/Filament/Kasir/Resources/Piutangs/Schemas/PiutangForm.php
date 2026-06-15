<?php

namespace App\Filament\Kasir\Resources\Piutangs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PiutangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('konsumen_id')
                    ->relationship('konsumen', 'nama_konsumen')
                    ->label('Nama Konsumen')
                    ->required()
                    ->searchable()
                    ->preload(),
                    
                TextInput::make('no_invoice')
                    ->label('Nomor Invoice')
                    ->required()
                    ->default(fn () => 'INV-PIU-' . date('Ymd') . '-' . rand(1000, 9999))
                    ->readOnly()
                    ->helperText('Nomor invoice dibuat otomatis oleh sistem'),
                    
                TextInput::make('total_piutang')
                    ->label('Total Piutang')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                    
                TextInput::make('sisa_piutang')
                    ->label('Sisa Piutang')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                    
                DatePicker::make('tanggal_jatuh_tempo')
                    ->label('Tanggal Jatuh Tempo')
                    ->required(),
                    
                Select::make('status')
                    ->options([
                        'Belum Lunas' => 'Belum Lunas', 
                        'Cicilan' => 'Cicilan', 
                        'Lunas' => 'Lunas'
                    ])
                    ->default('Belum Lunas')
                    ->required(),
            ]);
    }
}