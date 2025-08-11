<div class="card shadow h-100">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold text-primary"><i class="fas fa-history me-2"></i>Ventes Récentes</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID Vente</th>
                        <th>Date</th>
                        <th>Produits</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentSales as $sale)
                        <tr>
                            <td>#{{ $sale->id }}</td>
                            <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $sale->items->count() }}</td>
                            <td>{{ number_format($sale->total_amount, 2, ',', ' ') }} FCFA</td>
                            <td><a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-info" title="Voir les détails"><i class="fas fa-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Aucune vente récente trouvée.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>