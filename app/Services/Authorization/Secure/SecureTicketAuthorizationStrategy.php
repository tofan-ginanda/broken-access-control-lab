<?php

namespace App\Services\Authorization\Secure;

use App\Contracts\Authorization\TicketAuthorizationStrategy;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Attachment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class SecureTicketAuthorizationStrategy implements TicketAuthorizationStrategy
{
    public function canView(?User $actor, Ticket $ticket): bool
    {
        if ($actor === null) {
            return false;
        }

        return $actor->role === UserRole::ADMIN
            || ($actor->role === UserRole::STAFF && (int) $ticket->assigned_staff_id === (int) $actor->id)
            || ($actor->role === UserRole::USER && (int) $ticket->owner_id === (int) $actor->id);
    }

    public function canUpdate(?User $actor, Ticket $ticket): bool
    {
        if ($actor === null) {
            return false;
        }

        return $actor->role === UserRole::ADMIN
            || ($actor->role === UserRole::STAFF && (int) $ticket->assigned_staff_id === (int) $actor->id)
            || ($actor->role === UserRole::USER && (int) $ticket->owner_id === (int) $actor->id && $ticket->status === TicketStatus::OPEN);
    }

    public function canDelete(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null && $actor->role === UserRole::ADMIN;
    }

    public function canComment(?User $actor, Ticket $ticket): bool
    {
        return $this->canView($actor, $ticket);
    }

    public function canDownloadAttachment(?User $actor, Attachment $attachment): bool
    {
        return $this->canView($actor, $attachment->ticket);
    }

    public function canSeeInternalComments(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null && (
            $actor->role === UserRole::ADMIN
            || ($actor->role === UserRole::STAFF && (int) $ticket->assigned_staff_id === (int) $actor->id)
        );
    }

    public function canAssign(?User $actor, Ticket $ticket): bool
    {
        return $actor !== null && $actor->role === UserRole::ADMIN;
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
        $base = [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'category' => ['sometimes', 'string', 'max:100'],
            'priority' => ['sometimes', Rule::in(TicketPriority::ALL)],
        ];

        if ($actor?->role === UserRole::ADMIN || $actor?->role === UserRole::STAFF) {
            return [
                ...$base,
                'status' => ['sometimes', Rule::in(TicketStatus::ALL)],
                'owner_id' => ['prohibited'],
                'assigned_staff_id' => ['prohibited'],
            ];
        }

        return [
            ...$base,
            'status' => ['prohibited'],
            'owner_id' => ['prohibited'],
            'assigned_staff_id' => ['prohibited'],
        ];
    }

    public function updateFields(?User $actor): array
    {
        if ($actor?->role === UserRole::ADMIN || $actor?->role === UserRole::STAFF) {
            return ['title', 'description', 'category', 'priority', 'status'];
        }

        return ['title', 'description', 'category', 'priority'];
    }
}
