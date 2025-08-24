<?php

namespace App\Enums;

enum TypeTicket: string
{
    case OneWay = 'one_way';
    case RoundTrip = 'round_trip';
}
