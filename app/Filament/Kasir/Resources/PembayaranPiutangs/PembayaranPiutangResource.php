<?php

namespace App\Filament\Kasir\Resources\PembayaranPiutangs;

use App\Filament\Kasir\Resources\PembayaranPiutangs\Pages\CreatePembayaranPiutang;
use App\Filament\Kasir\Resources\PembayaranPiutangs\Pages\EditPembayaranPiutang;
use App\Filament\Kasir\Resources\PembayaranPiutangs\Pages\ListPembayaranPiutangs;
use App\Filament\Kasir\Resources\PembayaranPiutangs\Schemas\PembayaranPiutangForm;
use App\Filament\Kasir\Resources\PembayaranPiutangs\Tables\PembayaranPiutangsTable;
use App\Models\PembayaranPiutang;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PembayaranPiutangResource extends Resource
{
    protected static ?string $model = PembayaranPiutang::class;

    // Label sidebar
    protected static ?string $navigationLabel = 'Pembayaran Piutang';

    // Label jamak di tabel
    protected static ?string $pluralModelLabel = 'Pembayaran Piutang';

    // Label tunggal
    protected static ?string $modelLabel = 'Pembayaran Piutang';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'no_kuitansi';

    public static function form(Schema $schema): Schema
    {
        return PembayaranPiutangForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PembayaranPiutangsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPembayaranPiutangs::route('/'),
            'create' => CreatePembayaranPiutang::route('/create'),
            'edit' => EditPembayaranPiutang::route('/{record}/edit'),
        ];
    }
}
