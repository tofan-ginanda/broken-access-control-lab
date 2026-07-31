<x-app-layout title="Daftar Tiket" :breadcrumbs="['Dashboard' => route('dashboard'), 'Tiket' => '#']">
    <div class="content-panel p-3">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <form class="d-flex flex-wrap gap-2" method="GET">
                <input class="form-control" style="max-width: 240px" name="q" value="{{ request('q') }}" placeholder="Cari judul tiket" aria-label="Cari judul tiket">
                <select class="form-select" style="max-width: 180px" name="status" aria-label="Filter status">
                    <option value="">Semua status</option>
                    @foreach (['open','assigned','in_progress','resolved','closed'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Filter</button>
            </form>
            <a class="btn btn-primary" href="{{ route('tickets.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Buat Tiket</a>
        </div>

        @if ($tickets->isEmpty())
            <x-empty-state message="Belum ada tiket yang dibuat." />
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nomor</th><th>Judul</th><th>Pemilik</th><th>Staff</th><th>Prioritas</th><th>Status</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr>
                                <td>{{ $ticket->ticket_number }}</td>
                                <td>{{ $ticket->title }}</td>
                                <td>{{ $ticket->owner->name }}</td>
                                <td>{{ $ticket->assignedStaff?->name ?? '-' }}</td>
                                <td><x-priority-badge :priority="$ticket->priority" /></td>
                                <td><x-status-badge :status="$ticket->status" /></td>
                                <td><a class="btn btn-outline-primary btn-sm" href="{{ route('tickets.show', $ticket) }}">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination-wrapper :paginator="$tickets" />
        @endif
    </div>
</x-app-layout>
