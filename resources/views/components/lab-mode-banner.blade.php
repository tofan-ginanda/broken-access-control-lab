@php($mode = config('lab.mode', 'secure'))
<div class="alert lab-banner {{ $mode === 'vulnerable' ? 'alert-warning' : 'alert-success' }}" role="status">
    <div class="container-fluid px-3 px-md-4 d-flex align-items-center gap-2">
        <i class="bi {{ $mode === 'vulnerable' ? 'bi-exclamation-triangle' : 'bi-shield-check' }}" aria-hidden="true"></i>
        <strong>{{ $mode === 'vulnerable' ? 'Vulnerable Mode' : 'Secure Mode' }}</strong>
        <span class="small">{{ $mode === 'vulnerable' ? 'Mode laboratorium rentan aktif untuk simulasi terkontrol.' : 'Kontrol autentikasi dan otorisasi aktif.' }}</span>
    </div>
</div>
