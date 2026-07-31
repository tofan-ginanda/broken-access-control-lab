<?php

namespace App\Http\Controllers\Web\Staff;

use App\Contracts\Authorization\AccessStrategy;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(private readonly AccessStrategy $access)
    {
    }

    public function index(Request $request): View
    {
        $query = Ticket::query()->with(['owner', 'assignedStaff']);

        if (config('lab.mode') === 'secure') {
            $query->where('assigned_staff_id', $request->user()->id);
        }

        return view('staff.tickets.index', ['tickets' => $query->latest()->paginate(10)]);
    }

    public function show(Request $request, Ticket $ticket): View
    {
        if (! $this->access->canViewTicket($request->user(), $ticket)) {
            abort(403);
        }

        $ticket->load(['owner', 'assignedStaff', 'comments.author', 'attachments.uploader']);

        return view('user.tickets.show', ['ticket' => $ticket, 'comments' => $ticket->comments]);
    }

    public function updateStatus(Request $request, Ticket $ticket): RedirectResponse
    {
        if (! $this->access->canUpdateTicket($request->user(), $ticket)) {
            abort(403);
        }

        $data = $request->validate(['status' => ['required', Rule::in(TicketStatus::ALL)]]);
        $ticket->update($data);

        return back()->with('success', 'Status tiket berhasil diperbarui.');
    }
}
