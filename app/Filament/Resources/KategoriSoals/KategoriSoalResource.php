<?php

namespace App\Filament\Resources\KategoriSoals;

use App\Filament\Resources\KategoriSoals\Pages\CreateKategoriSoal;
use App\Filament\Resources\KategoriSoals\Pages\EditKategoriSoal;
use App\Filament\Resources\KategoriSoals\Pages\ListKategoriSoals;
use App\Filament\Resources\KategoriSoals\Schemas\KategoriSoalForm;
use App\Filament\Resources\KategoriSoals\Tables\KategoriSoalsTable;
use App\Models\KategoriSoal;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KategoriSoalResource extends Resource
{
    protected static ?string $model = KategoriSoal::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Soal';
    protected static ?string $modelLabel = 'Kategori Soal';
    protected static ?string $pluralModelLabel = 'Kategori Soal';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return KategoriSoalForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KategoriSoalsTable::configure($table);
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
            'index' => ListKategoriSoals::route('/'),
            'create' => CreateKategoriSoal::route('/create'),
            'edit' => EditKategoriSoal::route('/{record}/edit'),
        ];
    }
}
