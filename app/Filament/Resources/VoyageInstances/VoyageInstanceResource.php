<?php

namespace App\Filament\Resources\VoyageInstances;

use App\Filament\Resources\VoyageInstances\Pages\CreateVoyageInstance;
use App\Filament\Resources\VoyageInstances\Pages\EditVoyageInstance;
use App\Filament\Resources\VoyageInstances\Pages\ListVoyageInstances;
use App\Filament\Resources\VoyageInstances\Pages\ViewVoyageInstance;
use App\Filament\Resources\VoyageInstances\Schemas\VoyageInstanceForm;
use App\Filament\Resources\VoyageInstances\Schemas\VoyageInstanceInfolist;
use App\Filament\Resources\VoyageInstances\Tables\VoyageInstancesTable;
use App\Models\VoyageInstance;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VoyageInstanceResource extends Resource
{
    protected static ?string $model = VoyageInstance::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'numero';

    public static function form(Schema $schema): Schema
    {
        return VoyageInstanceForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VoyageInstanceInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VoyageInstancesTable::configure($table);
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
            'index' => ListVoyageInstances::route('/'),
            'create' => CreateVoyageInstance::route('/create'),
            'view' => ViewVoyageInstance::route('/{record}'),
            'edit' => EditVoyageInstance::route('/{record}/edit'),
        ];
    }
}
