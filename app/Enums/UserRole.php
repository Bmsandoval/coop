<?php

namespace App\Enums;

enum UserRole: string
{
    case OwnerAdmin = 'owner_admin';
    case Manager = 'manager';
    case Employee = 'employee';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
