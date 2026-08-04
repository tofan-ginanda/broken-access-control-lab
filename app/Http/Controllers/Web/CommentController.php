<?php

namespace App\Http\Controllers\Web;

use App\Contracts\Authorization\TicketAuthorizationStrategy;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(private readonly TicketAuthorizationStrategy $tickets) {}

    public function store(Request $request, Ticket $ticket): RedirectResponse
    {
        if (! $this->tickets->canComment($request->user(), $ticket)) {
            abort(403);
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'is_internal' => ['sometimes', 'boolean'],
        ]);

        $canInternal = in_array($request->user()->role, [UserRole::STAFF, UserRole::ADMIN], true);
        $ticket->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
            'is_internal' => $canInternal && $request->boolean('is_internal'),
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }
}
