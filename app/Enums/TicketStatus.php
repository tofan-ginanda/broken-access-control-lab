<?php

namespace App\Enums;

final class TicketStatus
{
    public const OPEN = 'open';

    public const ASSIGNED = 'assigned';

    public const IN_PROGRESS = 'in_progress';

    public const RESOLVED = 'resolved';

    public const CLOSED = 'closed';

    public const ALL = [self::OPEN, self::ASSIGNED, self::IN_PROGRESS, self::RESOLVED, self::CLOSED];
}
