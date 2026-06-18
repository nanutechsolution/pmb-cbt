<?php

namespace App\Filament\Resources\SubKategoriSoals;

use App\Filament\Resources\SubKategoriSoals\Pages\CreateSubKategoriSoal;
use App\Filament\Resources\SubKategoriSoals\Pages\EditSubKategoriSoal;
use App\Filament\Resources\SubKategoriSoals\Pages\ListSubKategoriSoals;
use App\Filament\Resources\SubKategoriSoals\Schemas\SubKategoriSoalForm;
use App\Filament\Resources\SubKategoriSoals\Tables\SubKategoriSoalsTable;
use App\Models\SubKategoriSoal;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SubKategoriSoalResource extends Resource
{
    protected static ?string $model = SubKategoriSoal::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQueueList;
    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Soal';
    protected static ?string $modelLabel = 'Sub Kategori Soal';
    protected static ?string $pluralModelLabel = 'Sub Kategori Soal';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return SubKategoriSoalForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubKategoriSoalsTable::configure($table);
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
            'index' => ListSubKategoriSoals::route('/'),
            'create' => CreateSubKategoriSoal::route('/create'),
            'edit' => EditSubKategoriSoal::route('/{record}/edit'),
        ];
    }
}
