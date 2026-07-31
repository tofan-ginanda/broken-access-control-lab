<x-app-layout title="Audit Log" :breadcrumbs="['Dashboard' => route('dashboard'), 'Audit Log' => '#']">
    <div class="content-panel p-3">
        <form class="d-flex flex-wrap gap-2 mb-3" method="GET">
            <input class="form-control" style="max-width: 140px" name="method" value="{{ request('method') }}" placeholder="Method" aria-label="Filter metode HTTP">
            <input class="form-control" style="max-width: 140px" name="response_status" value="{{ request('response_status') }}" placeholder="Status" aria-label="Filter status response">
            <input class="form-control" style="max-width: 220px" name="route_name" value="{{ request('route_name') }}" placeholder="Route" aria-label="Filter route">
            <select class="form-select" style="max-width: 180px" name="lab_mode" aria-label="Filter mode">
                <option value="">Semua mode</option>
                @foreach (['secure','vulnerable'] as $mode)
                    <option value="{{ $mode }}" @selected(request('lab_mode') === $mode)>{{ ucfirst($mode) }}</option>
                @endforeach
            </select>
            <select class="form-select" style="max-width: 220px" name="user_id" aria-label="Filter pengguna">
                <option value="">Semua pengguna</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary" type="submit">Filter</button>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Waktu</th><th>User</th><th>Method</th><th>Path</th><th>Route</th><th>Status</th><th>Mode</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td>{{ $log->created_at?->format('d M Y H:i:s') }}</td>
                            <td>{{ $log->user?->name ?? 'Guest' }}</td>
                            <td>{{ $log->method }}</td>
                            <td>{{ $log->path }}</td>
                            <td>{{ $log->route_name ?? '-' }}</td>
                            <td>{{ $log->response_status }}</td>
                            <td>{{ $log->lab_mode }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination-wrapper :paginator="$logs" />
    </div>
</x-app-layout>
