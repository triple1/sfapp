<?php

namespace App\Domain\Enum;

enum UserAppStatus: string
{
    case STATUS_ACTIVE = 'STATUS_ACTIVE';
    case STATUS_INACTIVE = 'STATUS_INACTIVE';

    /**
     * @return string[]
     */
    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}
