<?php

namespace App\Contracts\Authorization;

use App\Models\Attachment;
use App\Models\Ticket;
use App\Models\User;

interface AccessStrategy
{
    public function mode(): string;

    /**
     * @param  array<int, string>  $roles
     */
    public function allowsRole(?User $user, array $roles): bool;

    public function canViewProfile(?User $actor, User $profile): bool;

    public function canUpdateProfile(?User $actor, User $profile): bool;

    public function canViewTicket(?User $actor, Ticket $ticket): bool;

    public function canUpdateTicket(?User $actor, Ticket $ticket): bool;

    public function canDeleteTicket(?User $actor, Ticket $ticket): bool;

    public function canCommentTicket(?User $actor, Ticket $ticket): bool;

    public function canDownloadAttachment(?User $actor, Attachment $attachment): bool;

    public function canSeeInternalComments(?User $actor, Ticket $ticket): bool;

    public function canAssignTicket(?User $actor, Ticket $ticket): bool;

    public function canAdmin(?User $actor): bool;
}
