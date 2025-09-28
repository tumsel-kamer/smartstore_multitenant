@props([
    'title',
    'color' => 'primary',
    'icon',
    'amount' => 0,
    'count' => 0,
    'countLabel' => 'transactions',
    'trend' => null, // 'up', 'down', or null
    'percentChange' => 0,
    'trendIsPositive' => true, // true if 'up' is good, false if 'up' is bad
])

<div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100 border-left-{{ $color }} shadow-sm py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-{{ $color }} text-uppercase mb-1">{{ $title }}</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($amount, 2) }} MAD</div>
                    <small class="text-muted">{{ $count }} {{ $countLabel }}</small>
                    
                    @if(isset($trend))
                        <div class="mt-2">
                            @php
                                $upColor = $trendIsPositive ? 'success' : 'danger';
                                $downColor = $trendIsPositive ? 'danger' : 'success';
                            @endphp
                            @if($trend === 'up')
                                <span class="text-{{ $upColor }} me-2"><i class="fas fa-arrow-up"></i> {{ $percentChange }}%</span>
                            @elseif($trend === 'down')
                                <span class="text-{{ $downColor }} me-2"><i class="fas fa-arrow-down"></i> {{ $percentChange }}%</span>
                            @else
                                <span class="text-secondary me-2"><i class="fas fa-minus"></i> {{ $percentChange }}%</span>
                            @endif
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
