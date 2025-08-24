<?php

namespace App\Enums;

enum StatutUser: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Blocked = 'blocked';
}
