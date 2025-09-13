@props(['paginator'])

@if ($paginator->hasPages())
    <div class="card-footer">
        {{ $paginator->appends(request()->query())->links('pagination.bootstrap-5') }}
    </div>
@endif