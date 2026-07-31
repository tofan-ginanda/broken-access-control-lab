<x-app-layout title="Detail Pengguna" :breadcrumbs="['Dashboard' => route('dashboard'), 'Pengguna' => route('admin.users.index'), $profile->name => '#']">
    <div class="content-panel p-3">
        <h2 class="h5">Informasi Pengguna</h2>
        <dl class="row">
            <dt class="col-sm-3">Nama</dt><dd class="col-sm-9">{{ $profile->name }}</dd>
            <dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $profile->email }}</dd>
            <dt class="col-sm-3">Role</dt><dd class="col-sm-9"><x-role-badge :role="$profile->role" /></dd>
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9"><x-status-badge :status="$profile->account_status" /></dd>
        </dl>
        <form method="POST" action="{{ route('profiles.update', $profile) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="name">Nama</label>
                    <input class="form-control" id="name" name="name" value="{{ old('name', $profile->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" type="email" name="email" value="{{ old('email', $profile->email) }}" required>
                </div>
            </div>
            <div class="mt-3">
                <x-loading-button label="Simpan Profil" />
            </div>
        </form>
    </div>
</x-app-layout>
