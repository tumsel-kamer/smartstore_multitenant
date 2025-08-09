@props([
    'type',
    'icon',
    'number',
    'label',
    'change',
    'changeType' => 'positive',
    'delay'
])

<div class="col-xl-2 col-md-4 col-sm-6 mb-4">
    <div class="stats-card {{ $type }} fade-in delay-{{ $delay }} h-100">
        <div class="stats-icon {{ $type }}"><i class="{{ $icon }}"></i></div>
        <div class="stats-number">{{ $number }}</div>
        <div class="stats-label">{{ $label }}</div>
        <div class="stats-change {{ $changeType }}">{{ $change }}</div>
    </div>
</div>