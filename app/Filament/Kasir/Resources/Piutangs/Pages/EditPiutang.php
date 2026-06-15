<?php

namespace App\Filament\Kasir\Resources\Piutangs\Pages;

use App\Filament\Kasir\Resources\Piutangs\PiutangResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPiutang extends EditRecord
{
    protected static string $resource = PiutangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
