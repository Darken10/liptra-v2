<?php

namespace App\Filament\Resources\Articles\Schemas;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($set, ?string $state) {
                        $set('slug', Str::slug((string) $state));
                    }),
                Hidden::make('slug')
                    ->default(fn ($get) => Str::slug((string) $get('title'))),
                Textarea::make('excerpt')
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->columnSpanFull(),
                FileUpload::make('cover_uri')
                    ->label('Image de couverture')
                    ->image()
                    ->directory('articles'),
                Toggle::make('published')
                    ->required()
                    ->reactive(),
                DateTimePicker::make('published_at')
                    ->hidden(fn ($get) => (bool) $get('published') === true),
                Hidden::make('views')
                    ->default(0),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                        TextInput::make('slug')->required(),
                    ]),
                Hidden::make('author_id')
                    ->default(fn () => Auth::id()),
                Select::make('tags')
                    ->label('Tags')
                    ->multiple()
                    ->preload()
                    ->relationship('tags', 'name')
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                        TextInput::make('slug')->required(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
