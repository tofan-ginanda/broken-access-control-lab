@php($user = auth()->user())
<nav class="nav flex-column gap-1 p-3" aria-label="Navigasi utama">
    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
        <i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard
    </a>

    @if ($user && $user->role === 'user')
        <a class="nav-link {{ request()->routeIs('tickets.index', 'tickets.show', 'tickets.edit') ? 'active' : '' }}" href="{{ route('tickets.index') }}">
            <i class="bi bi-ticket-detailed" aria-hidden="true"></i> Tiket Saya
        </a>
        <a class="nav-link {{ request()->routeIs('tickets.create') ? 'active' : '' }}" href="{{ route('tickets.create') }}">
            <i class="bi bi-plus-square" aria-hidden="true"></i> Buat Tiket
        </a>
    @endif

    @if ($user && $user->role === 'staff')
        <a class="nav-link {{ request()->routeIs('staff.tickets.*') ? 'active' : '' }}" href="{{ route('staff.tickets.index') }}">
            <i class="bi bi-headset" aria-hidden="true"></i> Tiket Ditugaskan
        </a>
    @endif

    @if ($user && $user->role === 'admin')
        <a class="nav-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}" href="{{ route('admin.tickets.index') }}">
            <i class="bi bi-kanban" aria-hidden="true"></i> Seluruh Tiket
        </a>
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people" aria-hidden="true"></i> Manajemen Pengguna
        </a>
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-person-gear" aria-hidden="true"></i> Manajemen Role
        </a>
        <a class="nav-link {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}" href="{{ route('admin.audit-logs.index') }}">
            <i class="bi bi-clipboard-data" aria-hidden="true"></i> Audit Log
        </a>
    @endif

    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}">
        <i class="bi bi-person" aria-hidden="true"></i> Profil
    </a>
</nav>
