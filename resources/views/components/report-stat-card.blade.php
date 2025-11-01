@props([
    /** @var string */
    'title',
    /** @var string */
    'color' => 'primary',
    /** @var string */
    'icon',
    /** @var float|int */
    'amount' => 0,
    /** @var int */
    'count' => 0,
    /** @var string */
    'countLabel' => 'transactions',
    /** @var ?string ('up', 'down', or null) */
    'trend' => null,
    /** @var float|int */
    'percentChange' => 0,
    /** @var bool (true if 'up' is good, false if 'up' is bad) */
    'trendIsPositive' => true,
    /** @var string */
    'currency' => 'FCFA',
])

@php
    $trendIcon = $trend === 'up' ? 'fa-arrow-up' : ($trend === 'down' ? 'fa-arrow-down' : 'fa-minus');
    $trendColor = 'secondary'; // Default for no trend
    if ($trend === 'up') {
        $trendColor = $trendIsPositive ? 'success' : 'danger';
    } elseif ($trend === 'down') {
        $trendColor = $trendIsPositive ? 'danger' : 'success';
    }
@endphp

<div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100 border-left-{{ $color }} shadow-sm py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-{{ $color }} text-uppercase mb-1">{{ $title }}</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($amount, 2) }} {{ $currency }}</div>
                    <small class="text-muted">{{ $count }} {{ $countLabel }}</small>
                    
                    @if(isset($trend))
                        <div class="mt-2">
                            <span class="text-{{ $trendColor }} me-2"><i class="fas {{ $trendIcon }}"></i> {{ $percentChange }}%</span>
                            <span class="text-nowrap small">vs période précédente</span>
                        </div>
                    @endif

                    {{-- Slot for additional content like return rate --}}
                    @if($slot->isNotEmpty())
                        <div class="mt-2">
                            {{ $slot }}
                        </div>
                    @endif
                </div>
                <div class="col-auto">
                    <i class="fas {{ $icon }} fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
</div>
