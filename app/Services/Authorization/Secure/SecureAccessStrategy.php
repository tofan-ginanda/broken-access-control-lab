<?php

namespace App\Services\Authorization\Secure;

use App\Contracts\Authorization\AccessStrategy;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Attachment;
use App\Models\Ticket;
use App\Models\User;

class SecureAccessStrategy implements AccessStrategy
{
    public function mode(): string
    {
        return 'secure';
    }

    public function allowsRole(?User $user, array $roles): bool
    {
        return $user !== null && in_array($user->role, $roles, true);
    }

    public function canViewProfile(?User $actor, User $profile): bool
    {
        return $actor !== null && ($actor->id === $profile->id || $actor->role === UserRole::ADMIN);
    }

    public function canUpdateProfile(?User $actor, User $profile): bool
    {
        return $this->canViewProfile($actor, $profile);
    }

    public function canViewTicket(?User $actor, Ticket $ticket): bool
    {
        if ($actor === null) {
            return false;
        }

        return $actor->role === UserRole::ADMIN
            || ($actor->role === UserRole::STAFF && (int) $ticket->assigned_staff_id === (int) $actor->id)
            || ($actor->role === UserRole::USER && (int) $ticket->owner_id === (int) $actor->id);
    }

    public function canUpdateTicket(?User $actor, Ticket $ticket): bool
    {
        if ($actor === null) {
            return false;
        }

        return $actor->role === UserRole::ADMIN
            || ($actor->role === UserRole::STAFF && (int) $ticket->assigned_staff_id === (int) $actor->id)
            || ($actor->role === UserRole::USER && (int) $ticket->owner_id === (int) $actor->id && $ticket->status === TicketStatus::OPEN);
    }

    public function canDeleteTicket(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null && $actor->role === UserRole::ADMIN;
    }

    public function canCommentTicket(?User $actor, Ticket $ticket): bool
    {
        return $this->canViewTicket($actor, $ticket);
    }

    public function canDownloadAttachment(?User $actor, Attachment $attachment): bool
    {
        return $this->canViewTicket($actor, $attachment->ticket);
    }

    public function canSeeInternalComments(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null && (
            $actor->role === UserRole::ADMIN
            || ($actor->role === UserRole::STAFF && (int) $ticket->assigned_staff_id === (int) $actor->id)
        );
    }

    public function canAssignTicket(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null && $actor->role === UserRole::ADMIN;
    }

    public function canAdmin(?User $actor): bool
    {
        return $actor !== null && $actor->role === UserRole::ADMIN;
    }
}
