<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    /**
     * Avant la création: forcer un mot de passe aléatoire car la colonne n'est pas nullable
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Si aucun mot de passe n'est fourni, on en génère un aléatoire (sera hashé via le cast du modèle)
        if (empty($data['password'])) {
            $data['password'] = Str::password(32);
        }

        return $data;
    }

    /**
     * Après création: envoyer un email pour que l'utilisateur définisse son mot de passe
     */
    protected function afterCreate(): void
    {
        /** @var User $user */
        $user = $this->getRecord();

        if (filled($user->email)) {
            Password::sendResetLink([
                'email' => $user->email,
            ]);
        }
    }
}
