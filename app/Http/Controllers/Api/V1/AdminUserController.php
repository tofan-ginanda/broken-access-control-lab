<?php

namespace App\Http\Controllers\Api\V1;

use App\Contracts\Authorization\AdminAuthorizationStrategy;
use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function __construct(private readonly AdminAuthorizationStrategy $admin) {}

    public function index(): JsonResponse
    {
        return response()->json(['data' => User::query()->paginate(10)]);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json(['data' => $user]);
    }

    public function updateRole(Request $request, User $user): JsonResponse
    {
        $data = $request->validate(['role' => ['required', Rule::in(UserRole::ALL)]]);
        $user->update($data);

        return response()->json(['data' => $user->fresh()]);
    }

    public function updateStatus(Request $request, User $user): JsonResponse
    {
        $data = $request->validate(['account_status' => ['required', Rule::in(AccountStatus::ALL)]]);
        $user->update($data);

        return response()->json(['data' => $user->fresh()]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if (! $this->admin->canDeleteUser($request->user(), $user)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $user->delete();

        return response()->json(['message' => 'Pengguna berhasil dihapus.']);
    }
}
