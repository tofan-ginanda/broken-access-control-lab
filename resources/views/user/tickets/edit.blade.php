<x-app-layout title="Edit Tiket" :breadcrumbs="['Dashboard' => route('dashboard'), 'Tiket' => route('tickets.index'), 'Edit' => '#']">
    <div class="content-panel p-3">
        <form method="POST" action="{{ route('tickets.update', $ticket) }}">
            @csrf
            @method('PUT')
            @include('user.tickets.partials.form', ['ticket' => $ticket])
            <x-loading-button label="Simpan Tiket" />
        </form>
    </div>
</x-app-layout>
