<?php

namespace App\Filament\Kasir\Resources\Konsumens\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KonsumenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_konsumen')
                    ->required(),
                Textarea::make('alamat')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('no_telepon')
                    ->tel()
                    ->default(null),
            ]);
    }
}
