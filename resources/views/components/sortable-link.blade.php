@props([
    'column' => null,
    'sortBy' => null,  // Add both for compatibility
    'title',
    'sortColumn' => request('sort', 'created_at'),
    'sortDirection' => request('direction', 'desc')
])

@php
    // Use column if provided, otherwise use sortBy
    $sortField = $column ?? $sortBy;
    $isCurrentSort = $sortColumn === $sortField;
    $newDirection = $isCurrentSort && $sortDirection === 'asc' ? 'desc' : 'asc';
    $icon = '';
    
    if ($isCurrentSort) {
        $icon = $sortDirection === 'asc' 
            ? '<i class="fas fa-sort-up ms-1"></i>' 
            : '<i class="fas fa-sort-down ms-1"></i>';
    } else {
        $icon = '<i class="fas fa-sort ms-1 text-muted"></i>';
    }
@endphp

<a 
    href="{{ request()->fullUrlWithQuery(['sort' => $sortField, 'direction' => $newDirection]) }}"
    class="text-decoration-none text-dark d-flex align-items-center"
    wire:navigate
>
    <span class="me-1">{{ $title }}</span>
    {!! $icon !!}
</a>