<?php

namespace App\Enums;

enum UserRole: string
{
    case User = 'user';
    case Operator = 'operator';
    case Admin = 'admin';
}
