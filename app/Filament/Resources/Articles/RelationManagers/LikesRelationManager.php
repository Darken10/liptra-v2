<?php

namespace App\Filament\Resources\Articles\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\DeleteAction;
use Filament\Tables\Table;

class LikesRelationManager extends RelationManager
{
    protected static string $relationship = 'likes';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Par')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->since()->label('Ajouté'),
            ])
            ->recordActions([
                DeleteAction::make(),
            ]);
    }
}
