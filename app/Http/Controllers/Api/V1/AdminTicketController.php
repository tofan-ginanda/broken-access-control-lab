<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\AccountStatus;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminTicketController extends Controller
{
    public function assign(Request $request, Ticket $ticket): JsonResponse
    {
        $data = $request->validate([
            'assigned_staff_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', UserRole::STAFF)->where('account_status', AccountStatus::ACTIVE)],
        ]);

        $ticket->update([...$data, 'status' => $data['assigned_staff_id'] ? TicketStatus::ASSIGNED : $ticket->status]);

        return response()->json(['data' => $ticket->fresh()]);
    }

    public function updateStatus(Request $request, Ticket $ticket): JsonResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(TicketStatus::ALL)]]);
        $ticket->update($data);

        return response()->json(['data' => $ticket->fresh()]);
    }
}
