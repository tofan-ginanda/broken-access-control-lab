<x-app-layout title="Tiket Staff" :breadcrumbs="['Dashboard' => route('dashboard'), 'Tiket Staff' => '#']">
    <div class="content-panel p-3">
        @if ($tickets->isEmpty())
            <x-empty-state message="Belum ada tiket yang ditugaskan." />
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nomor</th><th>Judul</th><th>Pemilik</th><th>Prioritas</th><th>Status</th><th>Ubah Status</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr>
                                <td>{{ $ticket->ticket_number }}</td>
                                <td>{{ $ticket->title }}</td>
                                <td>{{ $ticket->owner->name }}</td>
                                <td><x-priority-badge :priority="$ticket->priority" /></td>
                                <td><x-status-badge :status="$ticket->status" /></td>
                                <td>
                                    <form method="POST" action="{{ route('staff.tickets.status', $ticket) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select class="form-select form-select-sm" name="status" aria-label="Status tiket">
                                            @foreach (['assigned','in_progress','resolved','closed'] as $status)
                                                <option value="{{ $status }}" @selected($ticket->status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-outline-primary btn-sm" type="submit">Simpan</button>
                                    </form>
                                </td>
                                <td><a class="btn btn-outline-primary btn-sm" href="{{ route('staff.tickets.show', $ticket) }}">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination-wrapper :paginator="$tickets" />
        @endif
    </div>
</x-app-layout>
