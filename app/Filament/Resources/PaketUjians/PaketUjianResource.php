<?php

namespace App\Filament\Resources\PaketUjians;

use App\Filament\Resources\PaketUjians\Pages\CreatePaketUjian;
use App\Filament\Resources\PaketUjians\Pages\EditPaketUjian;
use App\Filament\Resources\PaketUjians\Pages\ListPaketUjians;
use App\Filament\Resources\PaketUjians\Schemas\PaketUjianForm;
use App\Filament\Resources\PaketUjians\Tables\PaketUjiansTable;
use App\Models\PaketUjian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PaketUjianResource extends Resource
{
    protected static ?string $model = PaketUjian::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolderOpen;
    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Ujian';
    protected static ?string $modelLabel = 'Paket Ujian';
    protected static ?string $pluralModelLabel = 'Paket Ujian';
    protected static ?int $navigationSort = 4;
    public static function form(Schema $schema): Schema
    {
        return PaketUjianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaketUjiansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PaketUjianSoalsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPaketUjians::route('/'),
            'create' => CreatePaketUjian::route('/create'),
            'edit' => EditPaketUjian::route('/{record}/edit'),
            // 'soal' => Pages\ManagePaketSoal::route('/{record}/soal'),
        ];
    }
}
