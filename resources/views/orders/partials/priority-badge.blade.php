@switch($priority ?? 'normal')
    @case('urgent')
        <span class="badge bg-danger">
            <i class="fas fa-exclamation-triangle"></i> Urgente
        </span>
        @break
    @case('high')
        <span class="badge bg-warning">
            <i class="fas fa-arrow-up"></i> Élevée
        </span>
        @break
    @case('normal')
        <span class="badge bg-info">
            <i class="fas fa-minus"></i> Normale
        </span>
        @break
    @case('low')
        <span class="badge bg-secondary">
            <i class="fas fa-arrow-down"></i> Faible
        </span>
        @break
    @default
        <span class="badge bg-secondary">{{ ucfirst($priority) }}</span>
@endswitch-sm" role="group">
                                        <a href="{{ route('sales.show', $sale) }}" class="btn btn-outline-info" title="Détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('sales.receipt', $sale) }}" class="btn btn-outline-primary" 
                                           title="Ticket" target="_blank">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        @if($sale->status == 'completed' && $sale->can_be_refunded)
                                            <button class="btn btn-outline-warning" title="Rembourser"
                                                    onclick="confirmRefund({{ $sale->id }})">
                                                <i class="bi bi-arrow-return-left"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-basket text-muted" style="font-size: 2rem;"></i>
                                    <p class="text-muted mt-2">Aucune vente trouvée</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($sales->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Affichage de {{ $sales->firstItem() }} à {{ $sales->lastItem() }} sur {{ $sales->total() }} résultats
                        </small>
                    </div>
                    <div>
                        {{ $sales->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function resetFilters() {
    window.location.href = "{{ route('sales.index') }}";
}

function confirmRefund(saleId) {
    if (confirm('Êtes-vous sûr de vouloir rembourser cette vente ?')) {
        // Action de remboursement
        fetch(`/sales/${saleId}/refund`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert('Erreur lors du remboursement');
            }
        });
    }
}
</script>
@endpush