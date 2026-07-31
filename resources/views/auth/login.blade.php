<x-app-layout title="Masuk">
    <div class="row justify-content-center align-items-center" style="min-height: 72vh;">
        <div class="col-12 col-md-7 col-lg-5">
            <div class="content-panel p-4 shadow-sm">
                <h1 class="h3 mb-1">Sistem Helpdesk Layanan Internal</h1>
                <p class="text-muted mb-4">Broken Access Control Laboratory</p>
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                        <x-form-error name="email" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" type="password" name="password" required autocomplete="current-password">
                        <x-form-error name="password" />
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" id="remember" type="checkbox" name="remember" value="1">
                        <label class="form-check-label" for="remember">Ingat sesi</label>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">
                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
