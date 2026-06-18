<?php

namespace App\Filament\Resources\SubKategoriSoals\Pages;

use App\Filament\Resources\SubKategoriSoals\SubKategoriSoalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSubKategoriSoals extends ListRecords
{
    protected static string $resource = SubKategoriSoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
