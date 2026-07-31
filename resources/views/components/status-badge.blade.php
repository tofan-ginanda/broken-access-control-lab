@props(['status'])
@php
    $classes = [
        'open' => 'text-bg-secondary',
        'assigned' => 'text-bg-info',
        'in_progress' => 'text-bg-primary',
        'resolved' => 'text-bg-success',
        'closed' => 'text-bg-dark',
        'active' => 'text-bg-success',
        'inactive' => 'text-bg-secondary',
    ];
@endphp
<span class="badge {{ $classes[$status] ?? 'text-bg-light' }}">{{ str_replace('_', ' ', ucfirst($status)) }}</span>
