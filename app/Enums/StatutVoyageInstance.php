<?php

namespace App\Enums;

enum StatutVoyageInstance: string
{
    case Disponible = 'disponible';
    case Complet = 'complet';
    case Annule = 'annule';
}
