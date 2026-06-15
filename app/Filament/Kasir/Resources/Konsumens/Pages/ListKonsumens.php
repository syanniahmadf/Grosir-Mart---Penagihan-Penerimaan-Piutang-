<?php

namespace App\Filament\Kasir\Resources\Konsumens\Pages;

use App\Filament\Kasir\Resources\Konsumens\KonsumenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKonsumens extends ListRecords
{
    protected static string $resource = KonsumenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
