<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\AccountStatus;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        return view('admin.tickets.index', [
            'tickets' => Ticket::query()->with(['owner', 'assignedStaff'])->latest()->paginate(10),
            'staffUsers' => User::query()->where('role', UserRole::STAFF)->where('account_status', AccountStatus::ACTIVE)->get(),
        ]);
    }

    public function assign(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validate([
            'assigned_staff_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', UserRole::STAFF)->where('account_status', AccountStatus::ACTIVE)],
        ]);

        $ticket->update([...$data, 'status' => $data['assigned_staff_id'] ? TicketStatus::ASSIGNED : $ticket->status]);

        return back()->with('success', 'Penugasan tiket berhasil disimpan.');
    }

    public function updateStatus(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(TicketStatus::ALL)]]);
        $ticket->update($data);

        return back()->with('success', 'Status tiket berhasil diperbarui.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $ticket->delete();

        return back()->with('success', 'Tiket berhasil dihapus.');
    }
}
