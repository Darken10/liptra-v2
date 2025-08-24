<?php

namespace App\Filament\Resources\Compagnies\Schemas;

use Filament\Schemas\Schema;
use App\Enums\StatutCompagnie;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class CompagnieForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom')
                    ->required(),
                TextInput::make('sigle')
                    ->label('Sigle')
                    ->required(),
                TextInput::make('slogant')
                    ->label('Slogan'),
                Textarea::make('description')
                    ->label('Description')
                    ->columnSpanFull(),
                FileUpload::make('logo_uri')
                    ->label('Logo')
                    ->image()
                    ->disk('public')
                    ->directory('compagnies/logos')
                    ->visibility('public')
                    ->imageEditor()
                    ->downloadable()
                    ->openable(),
                TextInput::make('user_id')
                    ->label('Créé par')
                    ->disabled()
                    ->dehydrated(false)
                    ->hidden(),
                Select::make('statut')
                    ->label('Statut')
                    ->options(collect(StatutCompagnie::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                    ->default(StatutCompagnie::Actif->value)
                    ->native(false)
                    ->required(),
            ]);
    }
}
