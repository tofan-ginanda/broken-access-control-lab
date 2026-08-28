@php($mode = config('lab.mode', 'secure'))
@php($description = $mode === 'vulnerable'
    ? 'Lingkungan simulasi lokal untuk penelitian akademik.'
    : 'Kontrol otorisasi dan mitigasi sedang diterapkan.')
<div
    class="lab-mode-badge {{ $mode === 'vulnerable' ? 'lab-mode-badge-vulnerable' : 'lab-mode-badge-secure' }}"
    role="status"
    title="{{ $description }}"
>
    <i class="bi {{ $mode === 'vulnerable' ? 'bi-exclamation-triangle' : 'bi-shield-check' }}" aria-hidden="true"></i>
    <strong>{{ $mode === 'vulnerable' ? 'VULNERABLE LAB MODE' : 'SECURE LAB MODE' }}</strong>
</div>
