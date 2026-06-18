<?php

namespace App\Filament\Resources\PaketUjians\Pages;

use App\Filament\Resources\PaketUjians\PaketUjianResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPaketUjian extends EditRecord
{
    protected static string $resource = PaketUjianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
