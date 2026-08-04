<?php

namespace App\Http\Controllers\Web\Admin;

use App\Contracts\Authorization\AdminAuthorizationStrategy;
use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly AdminAuthorizationStrategy $admin) {}

    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->q, fn ($q, $search) => $q->where('name', 'like', '%'.$search.'%')->orWhere('email', 'like', '%'.$search.'%'))
            ->when($request->role, fn ($q, $role) => $q->where('role', $role))
            ->when($request->account_status, fn ($q, $status) => $q->where('account_status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', ['users' => $users]);
    }

    public function show(User $user): View
    {
        return view('admin.users.show', ['profile' => $user]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', Rule::in(UserRole::ALL)]]);
        $user->update($data);

        return back()->with('success', 'Role pengguna berhasil diperbarui.');
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['account_status' => ['required', Rule::in(AccountStatus::ALL)]]);
        $user->update($data);

        return back()->with('success', 'Status akun berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if (! $this->admin->canDeleteUser($request->user(), $user)) {
            abort(403);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
