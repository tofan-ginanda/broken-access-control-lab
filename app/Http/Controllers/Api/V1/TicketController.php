<?php

namespace App\Http\Controllers\Api\V1;

use App\Contracts\Authorization\AccessStrategy;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function __construct(private readonly AccessStrategy $access)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $query = Ticket::query()->with(['owner', 'assignedStaff']);

        if (config('lab.mode') === 'secure') {
            $user = $request->user();
            if ($user->role === UserRole::USER) {
                $query->where('owner_id', $user->id);
            } elseif ($user->role === UserRole::STAFF) {
                $query->where('assigned_staff_id', $user->id);
            }
        }

        return response()->json(['data' => $query->latest()->paginate(10)]);
    }

    public function store(Request $request): JsonResponse
    {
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

        if (! $this->access->canViewTicket($request->user(), $ticket)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        if (! $this->access->canSeeInternalComments($request->user(), $ticket)) {
            $ticket->setRelation('comments', $ticket->comments->where('is_internal', false)->values());
        }

        return response()->json(['data' => $ticket]);
    }

    public function update(Request $request, Ticket $ticket): JsonResponse
    {
        if (! $this->access->canUpdateTicket($request->user(), $ticket)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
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

        return response()->json(['data' => $ticket->fresh()]);
    }

    public function destroy(Request $request, Ticket $ticket): JsonResponse
    {
        if (! $this->access->canDeleteTicket($request->user(), $ticket)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $ticket->delete();

        return response()->json(['message' => 'Tiket berhasil dihapus.']);
    }
}
