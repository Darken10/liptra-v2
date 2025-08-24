<?php

namespace App\Enums;

enum MoyenPayment: string
{
    case MobileMoney = 'mobile_money';
    case Card = 'card';
    case Cash = 'cash';
}
