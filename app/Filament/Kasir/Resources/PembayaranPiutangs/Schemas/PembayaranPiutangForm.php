<?php

namespace App\Filament\Kasir\Resources\PembayaranPiutangs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PembayaranPiutangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('piutang_id')
                    ->relationship(
                        name: 'piutang', 
                        titleAttribute: 'no_invoice',
                        modifyQueryUsing: fn (Builder $query) => $query->with('konsumen')
                    )
                    ->getOptionLabelFromRecordUsing(fn (Model $record) => "{$record->no_invoice} - {$record->konsumen->nama_konsumen} (Sisa: Rp " . number_format($record->sisa_piutang, 0, ',', '.') . ")")
                    ->label('Nomor Invoice Piutang')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->helperText('Pilih tagihan berdasarkan Nomor Invoice atau Nama Konsumen'),
                    
                TextInput::make('no_kuitansi')
                    ->label('Nomor Kuitansi / Bukti Bayar')
                    ->required()
                    // Generate format berurutan: KTR-20260614-0001
                    ->default(fn () => 'KTR-' . date('Ymd') . '-' . str_pad(\App\Models\PembayaranPiutang::count() + 1, 4, '0', STR_PAD_LEFT))
                    ->readOnly()
                    ->helperText('Nomor kuitansi digenerate otomatis oleh sistem dan tidak dapat diubah'),
                    
                DatePicker::make('tanggal_bayar')
                    ->label('Tanggal Pembayaran')
                    ->default(now()) 
                    ->required(),
                    
                TextInput::make('nominal_bayar')
                    ->label('Nominal Pembayaran')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                    
                Select::make('metode_pembayaran')
                    ->options([
                        'Cash' => 'Cash',
                        'Transfer' => 'Transfer',
                    ])
                    ->default('Cash')
                    ->required(),
                    
                Textarea::make('keterangan')
                    ->label('Catatan / Keterangan')
                    ->placeholder('Contoh: Pembayaran cicilan pertama')
                    ->columnSpanFull() 
                    ->nullable(),
            ]);
    }
}