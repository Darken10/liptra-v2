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
                    $exit = Artisan::call('voyages:generate-instances', [
                        '--days' => 7,
                        '--all' => true,
                        '--ignore-periodicity' => true,
                    ]);
                    $output = trim(Artisan::output());
                    $count = 0;
                    if (preg_match('/Instances\s+créées:\s*(\d+)/u', $output, $m)) {
                        $count = (int) ($m[1] ?? 0);
                    }

                    $note = Notification::make()
                        ->title('Génération terminée')
                        ->body("Instances créées: {$count}")
                        ->success();

                    if ($count === 0) {
                        $note = $note->warning();
                    }

                    $note->send();
                }),
        ];
    }
}
