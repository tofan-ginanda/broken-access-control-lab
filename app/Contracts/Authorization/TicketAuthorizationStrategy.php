<?php

namespace App\Contracts\Authorization;

use App\Models\Attachment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

interface TicketAuthorizationStrategy
{
    public function canView(?User $actor, Ticket $ticket): bool;

    public function canUpdate(?User $actor, Ticket $ticket): bool;

    public function canDelete(?User $actor, Ticket $ticket): bool;

    public function canComment(?User $actor, Ticket $ticket): bool;

    public function canDownloadAttachment(?User $actor, Attachment $attachment): bool;

    public function canSeeInternalComments(?User $actor, Ticket $ticket): bool;

    public function canAssign(?User $actor, Ticket $ticket): bool;

    public function scopeVisibleTickets(Builder $query, ?User $actor): Builder;

    /**
     * @return array<string, array<int, mixed>>
     */
    public function updateRules(?User $actor, Ticket $ticket): array;

    /**
     * @return array<int, string>
     */
    public function updateFields(?User $actor): array;
}
