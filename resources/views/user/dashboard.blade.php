<x-app-layout title="Dashboard">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="content-panel metric p-3">
                <div class="text-muted small">Tiket Terkait</div>
                <div class="fs-2 fw-semibold">{{ $ticketCount }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-panel metric p-3">
                <div class="text-muted small">Tiket Open</div>
                <div class="fs-2 fw-semibold">{{ $openCount }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-panel metric p-3">
                <div class="text-muted small">{{ $user->role === 'admin' ? 'Audit Log' : 'Mode Lab' }}</div>
                <div class="fs-4 fw-semibold">{{ $user->role === 'admin' ? $auditCount : ucfirst(config('lab.mode')) }}</div>
            </div>
        </div>
    </div>

    <div class="content-panel p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Tiket Terbaru</h2>
            <a class="btn btn-primary btn-sm" href="{{ route('tickets.create') }}">
                <i class="bi bi-plus-lg" aria-hidden="true"></i> Buat Tiket
            </a>
        </div>
        @if ($recentTickets->isEmpty())
            <x-empty-state message="Belum ada tiket yang dibuat." />
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Judul</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentTickets as $ticket)
                            <tr>
                                <td>{{ $ticket->ticket_number }}</td>
                                <td>{{ $ticket->title }}</td>
                                <td><x-priority-badge :priority="$ticket->priority" /></td>
                                <td><x-status-badge :status="$ticket->status" /></td>
                                <td><a class="btn btn-outline-primary btn-sm" href="{{ route('tickets.show', $ticket) }}">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
