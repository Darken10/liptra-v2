<?php

namespace App\Enums;

enum StatutPayement: string
{
    case EnAttente = 'en_attente';
    case Reussi = 'reussi';
    case Echoue = 'echoue';
    case Annule = 'annule';
}
