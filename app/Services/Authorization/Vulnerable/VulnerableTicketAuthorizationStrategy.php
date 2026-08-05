<?php

namespace App\Services\Authorization\Vulnerable;

use App\Contracts\Authorization\TicketAuthorizationStrategy;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Attachment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class VulnerableTicketAuthorizationStrategy implements TicketAuthorizationStrategy
{
    public function canView(?User $actor, Ticket $ticket): bool
    {
        return true;
    }

    public function canUpdate(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null;
    }

    public function canDelete(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null;
    }

    public function canComment(?User $actor, Ticket $ticket): bool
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

    public function canAssign(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null;
    }

    public function scopeVisibleTickets(Builder $query, ?User $actor): Builder
    {
        if ($actor === null) {
            return $query->whereRaw('1 = 0');
        }

        if ($actor->role === UserRole::USER) {
            return $query->where('owner_id', $actor->id);
        }

        if ($actor->role === UserRole::STAFF) {
            return $query->where('assigned_staff_id', $actor->id);
        }

        return $query;
    }

    public function updateRules(?User $actor, Ticket $ticket): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'category' => ['sometimes', 'string', 'max:100'],
            'priority' => ['sometimes', Rule::in(TicketPriority::ALL)],
            'status' => ['sometimes', Rule::in(TicketStatus::ALL)],
            'owner_id' => ['sometimes', 'integer', 'exists:users,id'],
            'assigned_staff_id' => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
        ];
    }

    public function updateFields(?User $actor): array
    {
        return ['title', 'description', 'category', 'priority', 'status', 'owner_id', 'assigned_staff_id'];
    }
}
