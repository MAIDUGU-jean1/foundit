<?php

namespace App\Enums;

enum UserRole: string
{
    case USER = 'USER';
    case SUPER = 'SUPER';
    case MODERATOR = 'MODERATOR';
    case CAMPUS_STAFF = 'CAMPUS_STAFF';

    public function isAdmin(): bool
    {
        return in_array($this, [self::SUPER, self::MODERATOR, self::CAMPUS_STAFF], true);
    }

    public function label(): string
    {
        return match ($this) {
            self::USER => 'User',
            self::SUPER => 'Super Admin',
            self::MODERATOR => 'Moderator',
            self::CAMPUS_STAFF => 'Campus Staff',
        };
    }
}

