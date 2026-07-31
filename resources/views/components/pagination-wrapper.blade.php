@props(['paginator'])
@if ($paginator->hasPages())
    <div class="d-flex justify-content-end mt-3">
        {{ $paginator->links() }}
    </div>
@endif
