<?php

namespace App\Http\Controllers\Api\V1;

use App\Contracts\Authorization\AccessStrategy;
use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function __construct(private readonly AccessStrategy $access)
    {
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['data' => $request->user()]);
    }

    public function updateMe(Request $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'role' => ['sometimes', Rule::in(UserRole::ALL)],
            'account_status' => ['sometimes', Rule::in(AccountStatus::ALL)],
        ]);

        $safe = config('lab.mode') === 'vulnerable' ? $data : array_intersect_key($data, array_flip(['name', 'email']));
        $user->update($safe);

        return response()->json(['data' => $user->fresh()]);
    }

    public function updatePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return response()->json(['message' => 'Password berhasil diperbarui.']);
    }

    public function show(Request $request, User $user): JsonResponse
    {
        if (! $this->access->canViewProfile($request->user(), $user)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        return response()->json(['data' => $user]);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        if (! $this->access->canUpdateProfile($request->user(), $user)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'role' => ['sometimes', Rule::in(UserRole::ALL)],
            'account_status' => ['sometimes', Rule::in(AccountStatus::ALL)],
        ]);

        $safe = config('lab.mode') === 'vulnerable' || optional($request->user())->role === UserRole::ADMIN
            ? $data
            : array_intersect_key($data, array_flip(['name', 'email']));
        $user->update($safe);

        return response()->json(['data' => $user->fresh()]);
    }
}
