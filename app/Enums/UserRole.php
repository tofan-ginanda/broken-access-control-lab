<?php

namespace App\Enums;

final class UserRole
{
    public const USER = 'user';

    public const STAFF = 'staff';

    public const ADMIN = 'admin';

    public const ALL = [self::USER, self::STAFF, self::ADMIN];
}
