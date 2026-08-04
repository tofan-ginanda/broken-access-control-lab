<?php

namespace App\Services\Authorization\Vulnerable;

use App\Contracts\Authorization\ProfileAuthorizationStrategy;
use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Validation\Rule;

class VulnerableProfileAuthorizationStrategy implements ProfileAuthorizationStrategy
{
    public function canView(?User $actor, User $profile): bool
    {
        return $actor !== null;
    }

    public function canUpdate(?User $actor, User $profile): bool
    {
        return $actor !== null;
    }

    public function updateRules(?User $actor, User $profile): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users')->ignore($profile)],
            'role' => ['sometimes', Rule::in(UserRole::ALL)],
            'account_status' => ['sometimes', Rule::in(AccountStatus::ALL)],
        ];
    }

    public function updateFields(?User $actor, User $profile): array
    {
        return ['name', 'email', 'role', 'account_status'];
    }
}
