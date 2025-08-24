<?php

namespace App\Enums;

enum StatutCare: string
{
    case Disponible = 'disponible';
    case Maintenance = 'maintenance';
    case Indisponible = 'indisponible';
}
