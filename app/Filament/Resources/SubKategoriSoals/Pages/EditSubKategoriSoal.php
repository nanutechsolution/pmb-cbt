<?php

namespace App\Filament\Resources\SubKategoriSoals\Pages;

use App\Filament\Resources\SubKategoriSoals\SubKategoriSoalResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSubKategoriSoal extends EditRecord
{
    protected static string $resource = SubKategoriSoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
