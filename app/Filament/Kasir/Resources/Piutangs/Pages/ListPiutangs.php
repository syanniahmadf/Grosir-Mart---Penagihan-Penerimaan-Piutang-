<?php

namespace App\Filament\Kasir\Resources\Piutangs\Pages;

use App\Filament\Kasir\Resources\Piutangs\PiutangResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPiutangs extends ListRecords
{
    protected static string $resource = PiutangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
