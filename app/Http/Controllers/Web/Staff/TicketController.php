<?php

namespace App\Http\Controllers\Web\Staff;

use App\Contracts\Authorization\TicketAuthorizationStrategy;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(private readonly TicketAuthorizationStrategy $tickets) {}

    public function index(Request $request): View
    {
        $query = $this->tickets->scopeVisibleTickets(Ticket::query()->with(['owner', 'assignedStaff']), $request->user());

        return view('staff.tickets.index', ['tickets' => $query->latest()->paginate(10)]);
    }

    public function show(Request $request, Ticket $ticket): View
    {
        if (! $this->tickets->canView($request->user(), $ticket)) {
            abort(403);
        }

        $ticket->load(['owner', 'assignedStaff', 'comments.author', 'attachments.uploader']);

        return view('user.tickets.show', ['ticket' => $ticket, 'comments' => $ticket->comments]);
    }

    public function updateStatus(Request $request, Ticket $ticket): RedirectResponse
    {
        if (! $this->tickets->canUpdate($request->user(), $ticket)) {
            abort(403);
        }

        $data = $request->validate(['status' => ['required', Rule::in(TicketStatus::ALL)]]);
        $ticket->update($data);

        return back()->with('success', 'Status tiket berhasil diperbarui.');
    }
}
