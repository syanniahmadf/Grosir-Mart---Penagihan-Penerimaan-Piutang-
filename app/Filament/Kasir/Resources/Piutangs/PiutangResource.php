<?php

namespace App\Filament\Kasir\Resources\Piutangs;

use App\Filament\Kasir\Resources\Piutangs\Pages\CreatePiutang;
use App\Filament\Kasir\Resources\Piutangs\Pages\EditPiutang;
use App\Filament\Kasir\Resources\Piutangs\Pages\ListPiutangs;
use App\Filament\Kasir\Resources\Piutangs\Schemas\PiutangForm;
use App\Filament\Kasir\Resources\Piutangs\Tables\PiutangsTable;
use App\Models\Piutang;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PiutangResource extends Resource
{
    protected static ?string $model = Piutang::class;

    // Label sidebar
    protected static ?string $navigationLabel = 'Piutang';

    // Label jamak di tabel
    protected static ?string $pluralModelLabel = 'Piutang';

    // Label tunggal
    protected static ?string $modelLabel = 'Piutang';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'no_invoice';

    public static function form(Schema $schema): Schema
    {
        return PiutangForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PiutangsTable::configure($table);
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
            'index' => ListPiutangs::route('/'),
            'create' => CreatePiutang::route('/create'),
            'edit' => EditPiutang::route('/{record}/edit'),
        ];
    }
}
