<?php

namespace App\Contracts\Authorization;

use App\Models\User;

interface ProfileAuthorizationStrategy
{
    public function canView(?User $actor, User $profile): bool;

    public function canUpdate(?User $actor, User $profile): bool;

    /**
     * @return array<string, array<int, mixed>>
     */
    public function updateRules(?User $actor, User $profile): array;

    /**
     * @return array<int, string>
     */
    public function updateFields(?User $actor, User $profile): array;
}
