<?php

namespace App\Http\Controllers\Web;

use App\Contracts\Authorization\TicketAuthorizationStrategy;
use App\Enums\TicketPriority;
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
        $query = $this->tickets->scopeVisibleTickets(
            Ticket::query()->with(['owner', 'assignedStaff']),
            $request->user(),
        );

        $query->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->priority, fn ($q, $priority) => $q->where('priority', $priority))
            ->when($request->q, fn ($q, $search) => $q->where('title', 'like', '%'.$search.'%'));

        return view('user.tickets.index', ['tickets' => $query->latest()->paginate(10)->withQueryString()]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()?->role === 'user', 403);

        return view('user.tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->role === 'user', 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'priority' => ['required', Rule::in(TicketPriority::ALL)],
        ]);

        $ticket = Ticket::create([
            ...$data,
            'ticket_number' => 'TKT-'.str_pad((string) (Ticket::query()->max('id') + 1), 6, '0', STR_PAD_LEFT),
            'owner_id' => $request->user()->id,
            'status' => TicketStatus::OPEN,
        ]);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Tiket berhasil dibuat.');
    }

    public function show(Request $request, Ticket $ticket): View
    {
        $ticket->load(['owner', 'assignedStaff', 'attachments.uploader', 'comments.author']);

        if (! $this->tickets->canView($request->user(), $ticket)) {
            abort(403);
        }

        $comments = $this->tickets->canSeeInternalComments($request->user(), $ticket)
            ? $ticket->comments
            : $ticket->comments->where('is_internal', false);

        return view('user.tickets.show', ['ticket' => $ticket, 'comments' => $comments]);
    }

    public function edit(Request $request, Ticket $ticket): View
    {
        if (! $this->tickets->canUpdate($request->user(), $ticket)) {
            abort(403);
        }

        return view('user.tickets.edit', ['ticket' => $ticket]);
    }

    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        if (! $this->tickets->canUpdate($request->user(), $ticket)) {
            abort(403);
        }

        $data = $request->validate($this->tickets->updateRules($request->user(), $ticket));
        $ticket->update(array_intersect_key($data, array_flip($this->tickets->updateFields($request->user()))));

        return redirect()->route('tickets.show', $ticket)->with('success', 'Tiket berhasil diperbarui.');
    }
}
