@props(['id', 'title' => 'Konfirmasi', 'message' => 'Lanjutkan tindakan ini?'])
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="{{ $id }}Label">{{ $title }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">{{ $message }}</div>
            <div class="modal-footer">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
