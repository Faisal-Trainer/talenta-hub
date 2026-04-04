<?php

namespace App\Enums;

enum UserRole: string
{
    case Talent = 'talent';
    case Umkm = 'umkm';
    case Admin = 'admin';
}
