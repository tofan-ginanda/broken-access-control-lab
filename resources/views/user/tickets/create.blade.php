<x-app-layout title="Buat Tiket" :breadcrumbs="['Dashboard' => route('dashboard'), 'Tiket' => route('tickets.index'), 'Buat' => '#']">
    <div class="content-panel p-3">
        <form method="POST" action="{{ route('tickets.store') }}">
            @csrf
            @include('user.tickets.partials.form', ['ticket' => null])
            <x-loading-button icon="bi-plus-lg" label="Buat Tiket" />
        </form>
    </div>
</x-app-layout>
