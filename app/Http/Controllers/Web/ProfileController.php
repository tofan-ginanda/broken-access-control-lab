<?php

namespace App\Http\Controllers\Web;

use App\Contracts\Authorization\ProfileAuthorizationStrategy;
use App\Http\Controllers\Concerns\RespondsWithAuthorization;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use RespondsWithAuthorization;

    public function __construct(private readonly ProfileAuthorizationStrategy $profiles) {}

    public function self(Request $request): View
    {
        return view('user.profile', ['profile' => $request->user()]);
    }

    public function updateSelf(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate($this->profiles->updateRules($user, $user));
        $user->update(array_intersect_key($data, array_flip($this->profiles->updateFields($user, $user))));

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
        if (! $this->profiles->canView($request->user(), $user)) {
            abort(403);
        }

        return view('user.profile', ['profile' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if (! $this->profiles->canUpdate($request->user(), $user)) {
            abort(403);
        }

        $data = $request->validate($this->profiles->updateRules($request->user(), $user));
        $user->update(array_intersect_key($data, array_flip($this->profiles->updateFields($request->user(), $user))));

        return back()->with('success', 'Profil pengguna berhasil diperbarui.');
    }
}
