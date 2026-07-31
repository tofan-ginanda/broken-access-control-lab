<?php

namespace App\Http\Controllers\Web;

use App\Contracts\Authorization\AccessStrategy;
use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Concerns\RespondsWithAuthorization;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use RespondsWithAuthorization;

    public function __construct(private readonly AccessStrategy $access)
    {
    }

    public function self(Request $request): View
    {
        return view('user.profile', ['profile' => $request->user()]);
    }

    public function updateSelf(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'role' => ['sometimes', Rule::in(UserRole::ALL)],
            'account_status' => ['sometimes', Rule::in(AccountStatus::ALL)],
        ]);

        $safe = config('lab.mode') === 'vulnerable' ? $data : array_intersect_key($data, array_flip(['name', 'email']));
        $user->update($safe);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    public function show(Request $request, User $user): View
    {
        if (! $this->access->canViewProfile($request->user(), $user)) {
            abort(403);
        }

        return view('user.profile', ['profile' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if (! $this->access->canUpdateProfile($request->user(), $user)) {
            abort(403);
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

        return back()->with('success', 'Profil pengguna berhasil diperbarui.');
    }
}
