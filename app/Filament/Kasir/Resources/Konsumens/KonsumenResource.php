<?php

namespace App\Filament\Kasir\Resources\Konsumens;

use App\Filament\Kasir\Resources\Konsumens\Pages\CreateKonsumen;
use App\Filament\Kasir\Resources\Konsumens\Pages\EditKonsumen;
use App\Filament\Kasir\Resources\Konsumens\Pages\ListKonsumens;
use App\Filament\Kasir\Resources\Konsumens\Schemas\KonsumenForm;
use App\Filament\Kasir\Resources\Konsumens\Tables\KonsumensTable;
use App\Models\Konsumen;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KonsumenResource extends Resource
{
    protected static ?string $model = Konsumen::class;

    // Label sidebar
    protected static ?string $navigationLabel = 'Konsumen';

    // Label jamak di tabel
    protected static ?string $pluralModelLabel = 'Konsumen';

    // Label tunggal
    protected static ?string $modelLabel = 'Konsumen';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_konsumen';

    public static function form(Schema $schema): Schema
    {
        return KonsumenForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KonsumensTable::configure($table);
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
            'index' => ListKonsumens::route('/'),
            'create' => CreateKonsumen::route('/create'),
            'edit' => EditKonsumen::route('/{record}/edit'),
        ];
    }
}
