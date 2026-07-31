<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $query = Ticket::query()->with(['owner', 'assignedStaff']);

        if ($user->role === UserRole::USER) {
            $query->where('owner_id', $user->id);
        } elseif ($user->role === UserRole::STAFF) {
            $query->where('assigned_staff_id', $user->id);
        }

        return view('user.dashboard', [
            'user' => $user,
            'ticketCount' => (clone $query)->count(),
            'openCount' => (clone $query)->where('status', 'open')->count(),
            'recentTickets' => $query->latest()->take(5)->get(),
            'userCount' => User::query()->count(),
            'auditCount' => AuditLog::query()->count(),
        ]);
    }
}
