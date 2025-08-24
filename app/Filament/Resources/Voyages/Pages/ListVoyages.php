<?php

namespace App\Filament\Resources\Voyages\Pages;

use App\Filament\Resources\Voyages\VoyageResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Artisan;

class ListVoyages extends ListRecords
{
    protected static string $resource = VoyageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('generateInstances')
                ->label('Générer les instances')
                ->icon('heroicon-o-play')
                ->requiresConfirmation()
                ->action(function () {
                    Artisan::call('voyages:generate-instances', [
                        '--days' => 7,
                    ]);

                    Notification::make()
                        ->title('Génération terminée')
                        ->success()
                        ->send();
                }),
        ];
    }
}
