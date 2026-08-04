<?php

namespace App\Http\Controllers\Api\V1;

use App\Contracts\Authorization\ProfileAuthorizationStrategy;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function __construct(private readonly ProfileAuthorizationStrategy $profiles) {}

    public function me(Request $request): JsonResponse
    {
        return response()->json(['data' => $request->user()]);
    }

    public function updateMe(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $user->update(array_intersect_key($data, array_flip($request->allowedFields($this->profiles))));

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
        if (! $this->profiles->canView($request->user(), $user)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        return response()->json(['data' => $user]);
    }

    public function update(UpdateProfileRequest $request, User $user): JsonResponse
    {
        $data = $request->validated();
        $user->update(array_intersect_key($data, array_flip($request->allowedFields($this->profiles))));

        return response()->json(['data' => $user->fresh()]);
    }
}
