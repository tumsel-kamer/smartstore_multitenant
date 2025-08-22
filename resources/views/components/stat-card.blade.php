@props(['title', 'value', 'icon', 'color' => 'primary'])

<!-- Statistiques rapides -->
    <div class="card border-left-{{ $color }} shadow py-2" style="min-height: auto;">
        <div class="card-body">
            <div class="row g-0 align-items-center">
                <div class="col me-2">
                    <div class="text-xs fw-bold text-{{ $color }} text-uppercase mb-1">
                        {{ $title }}
                    </div>
                    <div class="h5 mb-0 fw-bold text-gray-800" style="word-break: break-word;">
                        {{ $value }}
                    </div>
                </div>
                <div class="col-auto">
                    <i class="fas {{ $icon }} fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
