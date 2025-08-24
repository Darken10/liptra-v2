<?php

namespace App\Filament\Resources\Articles\RelationManagers;

use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\RelationManagers\RelationManager;

class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('body')->required()->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Par')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('body')->wrap(),
                TextColumn::make('created_at')->since()->label('Ajouté'),
            ])
            ->recordActions([
                DeleteAction::make(),
            ]);
    }
}
