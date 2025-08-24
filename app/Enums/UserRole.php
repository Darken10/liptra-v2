<?php

namespace App\Enums;

enum UserRole: string
{
    case Client = 'client';
    case AdminCompagnie = 'admin_compagnie';
    case SuperAdmin = 'super_admin';
    case Agent = 'agent';
}
