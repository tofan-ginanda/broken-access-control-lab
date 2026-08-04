<?php

namespace App\Http\Controllers\Api\V1;

use App\Contracts\Authorization\TicketAuthorizationStrategy;
use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    public function __construct(private readonly TicketAuthorizationStrategy $tickets) {}

    public function store(Request $request, Ticket $ticket): JsonResponse
    {
        if (! $this->tickets->canComment($request->user(), $ticket)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $data = $request->validate([
            'attachment' => ['required', 'file', 'mimes:pdf,txt,jpg,jpeg,png', 'max:2048'],
        ]);

        $file = $data['attachment'];
        $path = $file->store('lab-attachments');
        $attachment = $ticket->attachments()->create([
            'uploaded_by' => $request->user()->id,
            'original_name' => $file->getClientOriginalName(),
            'stored_name' => basename($path),
            'path' => $path,
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => $file->getSize(),
        ]);

        return response()->json(['data' => $attachment], 201);
    }

    public function download(Request $request, Attachment $attachment): StreamedResponse|JsonResponse
    {
        $attachment->load('ticket');
        if (! $this->tickets->canDownloadAttachment($request->user(), $attachment)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        if (! Storage::disk('local')->exists($attachment->path)) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }
}
