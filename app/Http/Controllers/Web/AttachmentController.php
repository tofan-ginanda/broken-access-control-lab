<?php

namespace App\Http\Controllers\Web;

use App\Contracts\Authorization\TicketAuthorizationStrategy;
use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    public function __construct(private readonly TicketAuthorizationStrategy $tickets) {}

    public function store(Request $request, Ticket $ticket): RedirectResponse
    {
        if (! $this->tickets->canComment($request->user(), $ticket)) {
            abort(403);
        }

        $data = $request->validate([
            'attachment' => ['required', 'file', 'mimes:pdf,txt,jpg,jpeg,png', 'max:2048'],
        ]);

        $file = $data['attachment'];
        $path = $file->store('lab-attachments');

        $ticket->attachments()->create([
            'uploaded_by' => $request->user()->id,
            'original_name' => $file->getClientOriginalName(),
            'stored_name' => basename($path),
            'path' => $path,
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => $file->getSize(),
        ]);

        return back()->with('success', 'Lampiran berhasil diunggah.');
    }

    public function download(Request $request, Attachment $attachment): StreamedResponse
    {
        $attachment->load('ticket');

        if (! $this->tickets->canDownloadAttachment($request->user(), $attachment)) {
            abort(403);
        }

        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }
}
