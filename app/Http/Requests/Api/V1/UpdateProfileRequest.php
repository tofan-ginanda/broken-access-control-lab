<?php

namespace App\Http\Requests\Api\V1;

use App\Contracts\Authorization\ProfileAuthorizationStrategy;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(ProfileAuthorizationStrategy $profiles): bool
    {
        $profile = $this->route('user') instanceof User ? $this->route('user') : $this->user();

        return $profiles->canUpdate($this->user(), $profile);
    }

    public function rules(ProfileAuthorizationStrategy $profiles): array
    {
        $profile = $this->route('user') instanceof User ? $this->route('user') : $this->user();

        return $profiles->updateRules($this->user(), $profile);
    }

    public function allowedFields(ProfileAuthorizationStrategy $profiles): array
    {
        $profile = $this->route('user') instanceof User ? $this->route('user') : $this->user();

        return $profiles->updateFields($this->user(), $profile);
    }
}
