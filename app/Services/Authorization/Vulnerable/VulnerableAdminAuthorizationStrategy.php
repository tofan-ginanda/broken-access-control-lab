<?php

namespace App\Services\Authorization\Vulnerable;

use App\Contracts\Authorization\AdminAuthorizationStrategy;
use App\Models\User;

class VulnerableAdminAuthorizationStrategy implements AdminAuthorizationStrategy
{
    public function allowsRole(?User $actor, array $roles): bool
    {
        return $actor !== null;
    }

    public function canAdmin(?User $actor): bool
    {
        return $actor !== null;
    }

    public function canDeleteUser(?User $actor, User $target): bool
    {
        return $actor !== null;
    }
}
