@props(['role'])
@php($classes = ['user' => 'text-bg-secondary', 'staff' => 'text-bg-primary', 'admin' => 'text-bg-danger'])
<span class="badge {{ $classes[$role] ?? 'text-bg-light' }}">{{ ucfirst($role) }}</span>
