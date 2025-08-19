<div class="card border-left-{{ $color }} shadow h-100 py-2">
    <div class="card-body">
        <div class="row no-gutters align-items-center">
            <div class="col mr-2">
                <div class="text-xs fw-bold text-{{ $color }} text-uppercase mb-1">
                    {{ $title }}
                </div>
                <div class="h5 mb-0 fw-bold text-gray-800">{{ $value }}</div>
            </div>
            <div class="col-auto">
                <i class="fas {{ $icon }} fa-2x text-gray-300"></i>
            </div>
        </div>
    </div>
</div>
