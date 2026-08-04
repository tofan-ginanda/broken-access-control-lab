<?php

namespace App\Enums;

final class AccountStatus
{
    public const ACTIVE = 'active';

    public const INACTIVE = 'inactive';

    public const ALL = [self::ACTIVE, self::INACTIVE];
}
