@props(['activities'])

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-history me-2"></i>Activité Récente
        </h6>
    </div>
    <div class="card-body">
        <div class="timeline">
            @forelse($activities as $activity)
                <div class="timeline-item mb-3">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <i class="{{ $activity['icon'] }} fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $activity['title'] }}</h6>
                            <p class="mb-1 text-muted small">{{ $activity['description'] }}</p>
                            @if($activity['amount'])
                                <span class="badge bg-success">{{ format_currency($activity['amount']) }}</span>
                            @endif
                            <small class="text-muted d-block mt-1">{{ $activity['time'] }}</small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-4"><i class="fas fa-inbox fa-3x mb-3"></i><p>Aucune activité récente</p></div>
            @endforelse
        </div>
    </div>
</div>
