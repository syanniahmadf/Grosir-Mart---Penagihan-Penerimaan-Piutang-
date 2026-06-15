<?php

namespace App\Filament\Kasir\Resources\PembayaranPiutangs\Pages;

use App\Filament\Kasir\Resources\PembayaranPiutangs\PembayaranPiutangResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPembayaranPiutang extends EditRecord
{
    protected static string $resource = PembayaranPiutangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
