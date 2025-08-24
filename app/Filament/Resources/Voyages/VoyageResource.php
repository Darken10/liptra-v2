<?php

namespace App\Filament\Resources\Voyages;

use App\Filament\Resources\Voyages\Pages\CreateVoyage;
use App\Filament\Resources\Voyages\Pages\EditVoyage;
use App\Filament\Resources\Voyages\Pages\ListVoyages;
use App\Filament\Resources\Voyages\Pages\ViewVoyage;
use App\Filament\Resources\Voyages\Schemas\VoyageForm;
use App\Filament\Resources\Voyages\Tables\VoyagesTable;
use App\Models\Voyage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VoyageResource extends Resource
{
    protected static ?string $model = Voyage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return VoyageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VoyagesTable::configure($table);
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
            'index' => ListVoyages::route('/'),
            'create' => CreateVoyage::route('/create'),
            'view' => ViewVoyage::route('/{record}'),
            'edit' => EditVoyage::route('/{record}/edit'),
        ];
    }
}
