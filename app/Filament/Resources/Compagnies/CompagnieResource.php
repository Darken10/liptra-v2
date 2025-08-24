<?php

namespace App\Filament\Resources\Compagnies;

use App\Filament\Resources\Compagnies\Pages\CreateCompagnie;
use App\Filament\Resources\Compagnies\Pages\EditCompagnie;
use App\Filament\Resources\Compagnies\Pages\ListCompagnies;
use App\Filament\Resources\Compagnies\Pages\ViewCompagnie;
use App\Filament\Resources\Compagnies\Schemas\CompagnieForm;
use App\Filament\Resources\Compagnies\Schemas\CompagnieInfolist;
use App\Filament\Resources\Compagnies\Tables\CompagniesTable;
use App\Models\Compagnie;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CompagnieResource extends Resource
{
    protected static ?string $model = Compagnie::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CompagnieForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CompagnieInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompagniesTable::configure($table);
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
            'index' => ListCompagnies::route('/'),
            'create' => CreateCompagnie::route('/create'),
            'view' => ViewCompagnie::route('/{record}'),
            'edit' => EditCompagnie::route('/{record}/edit'),
        ];
    }
}
