<?php

namespace App\Http\Controllers\Api\V1;

use App\Contracts\Authorization\TicketAuthorizationStrategy;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UpdateTicketRequest;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function __construct(private readonly TicketAuthorizationStrategy $tickets) {}

    public function index(Request $request): JsonResponse
    {
        $query = $this->tickets->scopeVisibleTickets(
            Ticket::query()->with(['owner', 'assignedStaff']),
            $request->user(),
        );

        return response()->json(['data' => $query->latest()->paginate(10)]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()?->role === 'user', 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'priority' => ['required', Rule::in(TicketPriority::ALL)],
        ]);

        $nextId = (int) Ticket::query()->max('id') + 1;
        $ticket = Ticket::create([
            ...$data,
            'ticket_number' => 'TKT-'.str_pad((string) $nextId, 6, '0', STR_PAD_LEFT),
            'owner_id' => $request->user()->id,
            'status' => TicketStatus::OPEN,
        ]);

        return response()->json(['data' => $ticket], 201);
    }

    public function show(Request $request, Ticket $ticket): JsonResponse
    {
        $ticket->load(['owner', 'assignedStaff', 'attachments.uploader', 'comments.author']);

        if (! $this->tickets->canView($request->user(), $ticket)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        if (! $this->tickets->canSeeInternalComments($request->user(), $ticket)) {
            $ticket->setRelation('comments', $ticket->comments->where('is_internal', false)->values());
        }

        return response()->json(['data' => $ticket]);
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): JsonResponse
    {
        $data = $request->validated();
        $ticket->update(array_intersect_key($data, array_flip($request->allowedFields($this->tickets))));

        return response()->json(['data' => $ticket->fresh()]);
    }

    public function destroy(Request $request, Ticket $ticket): JsonResponse
    {
        if (! $this->tickets->canDelete($request->user(), $ticket)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $ticket->delete();

        return response()->json(['message' => 'Tiket berhasil dihapus.']);
    }
}
