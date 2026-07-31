<?php

namespace App\Services\Authorization\Vulnerable;

use App\Contracts\Authorization\AccessStrategy;
use App\Models\Attachment;
use App\Models\Ticket;
use App\Models\User;

class VulnerableAccessStrategy implements AccessStrategy
{
    public function mode(): string
    {
        return 'vulnerable';
    }

    public function allowsRole(?User $user, array $roles): bool
    {
        return $user !== null;
    }

    public function canViewProfile(?User $actor, User $profile): bool
    {
        return $actor !== null;
    }

    public function canUpdateProfile(?User $actor, User $profile): bool
    {
        return $actor !== null;
    }

    public function canViewTicket(?User $actor, Ticket $ticket): bool
    {
        return true;
    }

    public function canUpdateTicket(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null;
    }

    public function canDeleteTicket(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null;
    }

    public function canCommentTicket(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null;
    }

    public function canDownloadAttachment(?User $actor, Attachment $attachment): bool
    {
        return true;
    }

    public function canSeeInternalComments(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null;
    }

    public function canAssignTicket(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null;
    }

    public function canAdmin(?User $actor): bool
    {
        return $actor !== null;
    }
}
