@props(['title' => 'Dashboard', 'breadcrumbs' => []])
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-lab-mode-banner />
    <div class="container-fluid app-shell">
        <div class="row">
            @auth
                <x-sidebar />
            @endauth
            <main class="@auth col-12 col-md-9 col-lg-10 @else col-12 @endauth p-0">
                @auth
                    <header class="topbar px-3 px-md-4 py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h4 mb-0">{{ $title }}</h1>
                            <div class="small text-muted">{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-secondary btn-sm" type="submit">
                                <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Keluar
                            </button>
                        </form>
                    </header>
                @endauth
                <section class="p-3 p-md-4">
                    <x-breadcrumb :items="$breadcrumbs" />
                    <x-alert />
                    {{ $slot }}
                </section>
            </main>
        </div>
    </div>
</body>
</html>
