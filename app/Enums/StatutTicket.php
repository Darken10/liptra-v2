<?php

namespace App\Enums;

enum StatutTicket: string
{
    case Valid = 'valid';
    case Paused = 'paused';
    case Blocked = 'blocked';
    case Used = 'used';
    case Upcoming = 'upcoming';
    case Past = 'past';
    case Cancelled = 'cancelled';
}
