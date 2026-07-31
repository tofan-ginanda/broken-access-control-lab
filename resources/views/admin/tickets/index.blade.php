<x-app-layout title="Seluruh Tiket" :breadcrumbs="['Dashboard' => route('dashboard'), 'Seluruh Tiket' => '#']">
    <div class="content-panel p-3">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Nomor</th><th>Judul</th><th>Pemilik</th><th>Staff</th><th>Status</th><th>Penugasan</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->ticket_number }}</td>
                            <td>{{ $ticket->title }}</td>
                            <td>{{ $ticket->owner->name }}</td>
                            <td>{{ $ticket->assignedStaff?->name ?? '-' }}</td>
                            <td><x-status-badge :status="$ticket->status" /></td>
                            <td>
                                <form method="POST" action="{{ route('admin.tickets.assign', $ticket) }}" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select class="form-select form-select-sm" name="assigned_staff_id" aria-label="Tugaskan staff">
                                        <option value="">Tanpa staff</option>
                                        @foreach ($staffUsers as $staff)
                                            <option value="{{ $staff->id }}" @selected($ticket->assigned_staff_id === $staff->id)>{{ $staff->name }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-outline-primary btn-sm" type="submit">Simpan</button>
                                </form>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-outline-primary btn-sm" href="{{ route('tickets.show', $ticket) }}">Detail</a>
                                    <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus tiket ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination-wrapper :paginator="$tickets" />
    </div>
</x-app-layout>
