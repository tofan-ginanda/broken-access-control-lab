<?php

namespace App\Enums;

final class TicketPriority
{
    public const LOW = 'low';

    public const MEDIUM = 'medium';

    public const HIGH = 'high';

    public const ALL = [self::LOW, self::MEDIUM, self::HIGH];
}
