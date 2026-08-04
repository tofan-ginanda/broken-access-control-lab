<?php

namespace App\Services\Authorization\Secure;

use App\Contracts\Authorization\ProfileAuthorizationStrategy;
use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Validation\Rule;

class SecureProfileAuthorizationStrategy implements ProfileAuthorizationStrategy
{
    public function canView(?User $actor, User $profile): bool
    {
        return $actor !== null && ($actor->id === $profile->id || $actor->role === UserRole::ADMIN);
    }

    public function canUpdate(?User $actor, User $profile): bool
    {
        return $this->canView($actor, $profile);
    }

    public function updateRules(?User $actor, User $profile): array
    {
        $rules = [
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users')->ignore($profile)],
        ];

        if ($actor?->role === UserRole::ADMIN && $actor->id !== $profile->id) {
            return [
                ...$rules,
                'role' => ['sometimes', Rule::in(UserRole::ALL)],
                'account_status' => ['sometimes', Rule::in(AccountStatus::ALL)],
            ];
        }

        return [
            ...$rules,
            'role' => ['prohibited'],
            'account_status' => ['prohibited'],
        ];
    }

    public function updateFields(?User $actor, User $profile): array
    {
        if ($actor?->role === UserRole::ADMIN && $actor->id !== $profile->id) {
            return ['name', 'email', 'role', 'account_status'];
        }

        return ['name', 'email'];
    }
}
