@props(['type' => 'primary', 'icon', 'value', 'label'])

<div class="stats-card {{ $type }}">
    <div class="stats-icon {{ $type }}">
        <i class="fas {{ $icon }}"></i>
    </div>
    <div class="stats-number">{{ $value }}</div>
    <div class="stats-label">{{ $label }}</div>
</div>
