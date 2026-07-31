@props(['icon' => 'bi-save', 'label' => 'Simpan', 'type' => 'submit', 'variant' => 'primary'])
<button type="{{ $type }}" class="btn btn-{{ $variant }}">
    <i class="bi {{ $icon }}" aria-hidden="true"></i>
    {{ $label }}
</button>
