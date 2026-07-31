<x-app-layout title="Profil" :breadcrumbs="['Dashboard' => route('dashboard'), 'Profil' => '#']">
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="content-panel p-3">
                <h2 class="h5">Informasi Akun</h2>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nama</dt>
                    <dd class="col-sm-8">{{ $profile->name }}</dd>
                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $profile->email }}</dd>
                    <dt class="col-sm-4">Role</dt>
                    <dd class="col-sm-8"><x-role-badge :role="$profile->role" /></dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8"><x-status-badge :status="$profile->account_status" /></dd>
                </dl>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="content-panel p-3 mb-3">
                <h2 class="h5">Ubah Profil</h2>
                <form method="POST" action="{{ $profile->id === auth()->id() ? route('profile.update') : route('profiles.update', $profile) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name', $profile->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" type="email" name="email" value="{{ old('email', $profile->email) }}" required>
                    </div>
                    <x-loading-button label="Simpan Profil" />
                </form>
            </div>

            @if ($profile->id === auth()->id())
                <div class="content-panel p-3">
                    <h2 class="h5">Ubah Password</h2>
                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label" for="current_password">Password Saat Ini</label>
                            <input class="form-control" id="current_password" type="password" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Password Baru</label>
                            <input class="form-control" id="password" type="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                            <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" required>
                        </div>
                        <x-loading-button icon="bi-key" label="Ubah Password" />
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
