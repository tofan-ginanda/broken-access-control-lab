@props(['priority'])
@php($classes = ['low' => 'text-bg-secondary', 'medium' => 'text-bg-warning', 'high' => 'text-bg-danger'])
<span class="badge {{ $classes[$priority] ?? 'text-bg-light' }}">{{ ucfirst($priority) }}</span>
