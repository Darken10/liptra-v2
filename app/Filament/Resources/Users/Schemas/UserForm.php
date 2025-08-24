<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\SexeUser;
use App\Enums\UserRole;
use App\Enums\StatutUser;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use App\Filament\Resources\Users\Pages\CreateUser as CreateUserPage;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('first_name'),
                TextInput::make('last_name'),
                TextInput::make('phone'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                Select::make('sexe')
                    ->options(collect(SexeUser::cases())->mapWithKeys(fn ($c) => [$c->value => $c->name])->all())
                    ->default(SexeUser::Homme)
                    ->native(false)
                    ->nullable(),
                Select::make('statut')
                    ->options(collect(StatutUser::cases())->mapWithKeys(fn ($c) => [$c->value => $c->name])->all())
                    ->default(StatutUser::Active)
                    ->native(false)
                    ->nullable(),
                Select::make('role')
                    ->options(collect(UserRole::cases())->mapWithKeys(fn ($c) => [$c->value => $c->name])->all())
                    ->default(UserRole::Client)
                    ->native(false)
                    ->nullable(),
                Select::make('compagnie_id')
                    ->relationship('compagnie', 'name')
                    ->searchable()
                    ->native(false)
                    ->nullable(),
                TextInput::make('password')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->hidden(fn ($livewire) => $livewire instanceof CreateUserPage),
            ]);
    }
}
