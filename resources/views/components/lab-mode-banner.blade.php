@php($mode = config('lab.mode', 'secure'))
<div class="alert lab-banner {{ $mode === 'vulnerable' ? 'alert-warning' : 'alert-success' }}" role="status">
    <div class="container-fluid px-3 px-md-4 d-flex align-items-center gap-2 flex-wrap">
        <i class="bi {{ $mode === 'vulnerable' ? 'bi-exclamation-triangle' : 'bi-shield-check' }}" aria-hidden="true"></i>
        <strong>{{ $mode === 'vulnerable' ? 'VULNERABLE LAB MODE' : 'SECURE LAB MODE' }}</strong>
        <span class="small">{{ $mode === 'vulnerable' ? 'Lingkungan simulasi lokal untuk penelitian akademik.' : 'Kontrol otorisasi dan mitigasi sedang diterapkan.' }}</span>
    </div>
</div>
