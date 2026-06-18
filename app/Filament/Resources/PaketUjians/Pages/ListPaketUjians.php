<?php

namespace App\Filament\Resources\PaketUjians\Pages;

use App\Filament\Resources\PaketUjians\PaketUjianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPaketUjians extends ListRecords
{
    protected static string $resource = PaketUjianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
