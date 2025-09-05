@switch($status)
    @case('pending')
        <span class="badge bg-warning">
            <i class="fas fa-clock"></i> En attente
        </span>
        @break
    @case('confirmed')
        <span class="badge bg-info">
            <i class="fas fa-check"></i> Confirmée
        </span>
        @break
    @case('preparing')
        <span class="badge bg-primary">
            <i class="fas fa-boxes"></i> Préparation
        </span>
        @break
    @case('shipped')
        <span class="badge bg-secondary">
            <i class="fas fa-truck"></i> Expédiée
        </span>
        @break
    @case('delivered')
        <span class="badge bg-success">
            <i class="fas fa-home"></i> Livrée
        </span>
        @break
    @case('cancelled')
        <span class="badge bg-danger">
            <i class="fas fa-times"></i> Annulée
        </span>
        @break
    @default
        <span class="badge bg-secondary">{{ ucfirst($status) }}</span>
@endswitch