<?php

namespace App\Services\Authorization\Secure;

use App\Contracts\Authorization\AdminAuthorizationStrategy;
use App\Enums\UserRole;
use App\Models\User;

class SecureAdminAuthorizationStrategy implements AdminAuthorizationStrategy
{
    public function allowsRole(?User $actor, array $roles): bool
    {
        return $actor !== null && in_array($actor->role, $roles, true);
    }

    public function canAdmin(?User $actor): bool
    {
        return $actor !== null && $actor->role === UserRole::ADMIN;
    }

    public function canDeleteUser(?User $actor, User $target): bool
    {
        return $this->canAdmin($actor) && (int) $actor->id !== (int) $target->id;
    }
}
