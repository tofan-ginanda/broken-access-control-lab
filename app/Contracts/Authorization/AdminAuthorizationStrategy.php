<?php

namespace App\Contracts\Authorization;

use App\Models\User;

interface AdminAuthorizationStrategy
{
    /**
     * @param  array<int, string>  $roles
     */
    public function allowsRole(?User $actor, array $roles): bool;

    public function canAdmin(?User $actor): bool;

    public function canDeleteUser(?User $actor, User $target): bool;
}
