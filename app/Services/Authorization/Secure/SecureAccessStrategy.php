<?php

namespace App\Services\Authorization\Secure;

use App\Contracts\Authorization\AccessStrategy;
use App\Contracts\Authorization\AdminAuthorizationStrategy;
use App\Contracts\Authorization\ProfileAuthorizationStrategy;
use App\Contracts\Authorization\TicketAuthorizationStrategy;
use App\Models\Attachment;
use App\Models\Ticket;
use App\Models\User;

class SecureAccessStrategy implements AccessStrategy
{
    public function __construct(
        private readonly TicketAuthorizationStrategy $tickets = new SecureTicketAuthorizationStrategy,
        private readonly ProfileAuthorizationStrategy $profiles = new SecureProfileAuthorizationStrategy,
        private readonly AdminAuthorizationStrategy $admin = new SecureAdminAuthorizationStrategy,
    ) {}

    public function mode(): string
    {
        return 'secure';
    }

    public function allowsRole(?User $user, array $roles): bool
    {
        return $this->admin->allowsRole($user, $roles);
    }

    public function canViewProfile(?User $actor, User $profile): bool
    {
        return $this->profiles->canView($actor, $profile);
    }

    public function canUpdateProfile(?User $actor, User $profile): bool
    {
        return $this->profiles->canUpdate($actor, $profile);
    }

    public function canViewTicket(?User $actor, Ticket $ticket): bool
    {
        return $this->tickets->canView($actor, $ticket);
    }

    public function canUpdateTicket(?User $actor, Ticket $ticket): bool
    {
        return $this->tickets->canUpdate($actor, $ticket);
    }

    public function canDeleteTicket(?User $actor, Ticket $ticket): bool
    {
        return $this->tickets->canDelete($actor, $ticket);
    }

    public function canCommentTicket(?User $actor, Ticket $ticket): bool
    {
        return $this->tickets->canComment($actor, $ticket);
    }

    public function canDownloadAttachment(?User $actor, Attachment $attachment): bool
    {
        return $this->tickets->canDownloadAttachment($actor, $attachment);
    }

    public function canSeeInternalComments(?User $actor, Ticket $ticket): bool
    {
        return $this->tickets->canSeeInternalComments($actor, $ticket);
    }

    public function canAssignTicket(?User $actor, Ticket $ticket): bool
    {
        return $this->tickets->canAssign($actor, $ticket);
    }

    public function canAdmin(?User $actor): bool
    {
        return $this->admin->canAdmin($actor);
    }
}
