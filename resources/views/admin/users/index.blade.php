<x-app-layout title="Manajemen Pengguna" :breadcrumbs="['Dashboard' => route('dashboard'), 'Pengguna' => '#']">
    <div class="content-panel p-3">
        <form class="d-flex flex-wrap gap-2 mb-3" method="GET">
            <input class="form-control" style="max-width: 240px" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email" aria-label="Cari pengguna">
            <select class="form-select" style="max-width: 160px" name="role" aria-label="Filter role">
                <option value="">Semua role</option>
                @foreach (['user','staff','admin'] as $role)
                    <option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
            <select class="form-select" style="max-width: 180px" name="account_status" aria-label="Filter status akun">
                <option value="">Semua status</option>
                @foreach (['active','inactive'] as $status)
                    <option value="{{ $status }}" @selected(request('account_status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Filter</button>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Dibuat</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><x-role-badge :role="$user->role" /></td>
                            <td><x-status-badge :status="$user->account_status" /></td>
                            <td>{{ $user->created_at?->format('d M Y') }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.users.show', $user) }}">Detail</a>
                                    <form method="POST" action="{{ route('admin.users.role', $user) }}" class="d-flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select class="form-select form-select-sm" name="role" aria-label="Ubah role">
                                            @foreach (['user','staff','admin'] as $role)
                                                <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-outline-secondary btn-sm" type="submit">Role</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.status', $user) }}" class="d-flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select class="form-select form-select-sm" name="account_status" aria-label="Ubah status akun">
                                            @foreach (['active','inactive'] as $status)
                                                <option value="{{ $status }}" @selected($user->account_status === $status)>{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-outline-secondary btn-sm" type="submit">Status</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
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
        <x-pagination-wrapper :paginator="$users" />
    </div>
</x-app-layout>
