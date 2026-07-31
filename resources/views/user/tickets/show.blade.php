<x-app-layout title="Detail Tiket" :breadcrumbs="['Dashboard' => route('dashboard'), 'Tiket' => route('tickets.index'), $ticket->ticket_number => '#']">
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="content-panel p-3 mb-3">
                <div class="d-flex justify-content-between gap-2 align-items-start">
                    <div>
                        <h2 class="h4">{{ $ticket->title }}</h2>
                        <div class="text-muted">{{ $ticket->ticket_number }} · {{ $ticket->category }}</div>
                    </div>
                    <div class="d-flex gap-2">
                        <x-priority-badge :priority="$ticket->priority" />
                        <x-status-badge :status="$ticket->status" />
                    </div>
                </div>
                <hr>
                <p>{{ $ticket->description }}</p>
                <dl class="row mb-0">
                    <dt class="col-sm-3">Pemilik</dt><dd class="col-sm-9">{{ $ticket->owner->name }}</dd>
                    <dt class="col-sm-3">Staff</dt><dd class="col-sm-9">{{ $ticket->assignedStaff?->name ?? '-' }}</dd>
                </dl>
                @auth
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('tickets.edit', $ticket) }}"><i class="bi bi-pencil" aria-hidden="true"></i> Ubah Tiket</a>
                    </div>
                @endauth
            </div>

            <div class="content-panel p-3">
                <h3 class="h5">Komentar</h3>
                @forelse ($comments as $comment)
                    <div class="border-top py-3">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $comment->author->name }} <x-role-badge :role="$comment->author->role" /></strong>
                            <span class="small text-muted">{{ $comment->created_at?->format('d M Y H:i') }}</span>
                        </div>
                        @if ($comment->is_internal)
                            <span class="badge text-bg-warning my-2">Catatan Internal</span>
                        @endif
                        <p class="mb-0">{{ $comment->body }}</p>
                    </div>
                @empty
                    <x-empty-state message="Belum ada komentar." />
                @endforelse

                @auth
                    <form class="mt-3" method="POST" action="{{ route('tickets.comments.store', $ticket) }}">
                        @csrf
                        <label class="form-label" for="body">Tambah Komentar</label>
                        <textarea class="form-control mb-2" id="body" name="body" rows="3" required></textarea>
                        @if (in_array(auth()->user()->role, ['staff','admin'], true))
                            <div class="form-check mb-2">
                                <input class="form-check-input" id="is_internal" type="checkbox" name="is_internal" value="1">
                                <label class="form-check-label" for="is_internal">Catatan Internal</label>
                            </div>
                        @endif
                        <x-loading-button icon="bi-chat-left-text" label="Tambah Komentar" />
                    </form>
                @endauth
            </div>
        </div>
        <div class="col-lg-4">
            <div class="content-panel p-3">
                <h3 class="h5">Lampiran</h3>
                @forelse ($ticket->attachments as $attachment)
                    <div class="border-top py-2">
                        <div class="fw-semibold">{{ $attachment->original_name }}</div>
                        <div class="small text-muted">{{ $attachment->mime_type }} · {{ number_format($attachment->size / 1024, 1) }} KB · {{ $attachment->uploader->name }}</div>
                        <a class="btn btn-outline-primary btn-sm mt-2" href="{{ route('attachments.download', $attachment) }}">
                            <i class="bi bi-download" aria-hidden="true"></i> Unduh
                        </a>
                    </div>
                @empty
                    <x-empty-state message="Belum ada lampiran." />
                @endforelse

                @auth
                    <form class="mt-3" method="POST" action="{{ route('tickets.attachments.store', $ticket) }}" enctype="multipart/form-data">
                        @csrf
                        <label class="form-label" for="attachment">Unggah Lampiran</label>
                        <input class="form-control" id="attachment" type="file" name="attachment" accept=".pdf,.txt,.jpg,.jpeg,.png" required>
                        <div class="form-text">Format: PDF, TXT, JPG, JPEG, PNG. Ukuran maksimal: 2 MB.</div>
                        <x-loading-button icon="bi-upload" label="Unggah Lampiran" variant="secondary" />
                    </form>
                @endauth
            </div>
        </div>
    </div>
</x-app-layout>
