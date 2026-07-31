<?php

namespace App\Http\Controllers\Web;

use App\Contracts\Authorization\AccessStrategy;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(private readonly AccessStrategy $access)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Ticket::query()->with(['owner', 'assignedStaff']);

        if (config('lab.mode') === 'secure') {
            if ($user->role === UserRole::USER) {
                $query->where('owner_id', $user->id);
            } elseif ($user->role === UserRole::STAFF) {
                $query->where('assigned_staff_id', $user->id);
            }
        }

        $query->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->priority, fn ($q, $priority) => $q->where('priority', $priority))
            ->when($request->q, fn ($q, $search) => $q->where('title', 'like', '%'.$search.'%'));

        return view('user.tickets.index', ['tickets' => $query->latest()->paginate(10)->withQueryString()]);
    }

    public function create(): View
    {
        return view('user.tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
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

        if (! $this->access->canViewTicket($request->user(), $ticket)) {
            abort(403);
        }

        $comments = $this->access->canSeeInternalComments($request->user(), $ticket)
            ? $ticket->comments
            : $ticket->comments->where('is_internal', false);

        return view('user.tickets.show', ['ticket' => $ticket, 'comments' => $comments]);
    }

    public function edit(Request $request, Ticket $ticket): View
    {
        if (! $this->access->canUpdateTicket($request->user(), $ticket)) {
            abort(403);
        }

        return view('user.tickets.edit', ['ticket' => $ticket]);
    }

    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        if (! $this->access->canUpdateTicket($request->user(), $ticket)) {
            abort(403);
        }

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'category' => ['sometimes', 'string', 'max:100'],
            'priority' => ['sometimes', Rule::in(TicketPriority::ALL)],
            'status' => ['sometimes', Rule::in(TicketStatus::ALL)],
            'owner_id' => ['sometimes', 'integer', 'exists:users,id'],
            'assigned_staff_id' => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
        ]);

        if (config('lab.mode') === 'secure' && $request->user()->role === UserRole::USER) {
            $data = array_intersect_key($data, array_flip(['title', 'description', 'category', 'priority']));
        }

        $ticket->update($data);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Tiket berhasil diperbarui.');
    }
}
