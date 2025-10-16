@extends('layouts.app')

@section('title', 'Rapports d\'Ajustements d\'Inventaire')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Rapports d'Ajustements d'Inventaire</h6>
                    <div>
                        <a href="{{ route('inventory-adjustments.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    {{-- Filtres de date --}}
                    <form method="GET" action="{{ route('inventory-adjustments.reports') }}" class="row mb-4">
                        <div class="col-md-4">
                            <label for="date_from" class="form-label">Date de début</label>
                            <input type="date" 
                                   class="form-control" 
                                   id="date_from" 
                                   name="date_from" 
                                   value="{{ $dateFrom }}">
                        </div>
                        <div class="col-md-4">
                            <label for="date_to" class="form-label">Date de fin</label>
                            <input type="date" 
                                   class="form-control" 
                                   id="date_to" 
                                   name="date_to" 
                                   value="{{ $dateTo }}">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-filter"></i> Filtrer
                            </button>
                            <a href="{{ route('inventory-adjustments.reports') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-redo"></i> Réinitialiser
                            </a>
                        </div>
                    </form>

                    {{-- Statistiques globales --}}
                    <div class="row mb-4">
                        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Ajustements</p>
                                                <h5 class="font-weight-bolder">
                                                    {{ $stats['total_adjustments'] }}
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
                                                <i class="ni ni-settings text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-uppercase font-weight-bold">En attente</p>
                                                <h5 class="font-weight-bolder text-warning">
                                                    {{ $stats['pending_adjustments'] }}
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                                                <i class="ni ni-time-alarm text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Approuvés</p>
                                                <h5 class="font-weight-bolder text-success">
                                                    {{ $stats['approved_adjustments'] }}
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
                                                <i class="ni ni-check-bold text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-sm-6">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Articles ajustés</p>
                                                <h5 class="font-weight-bolder">
                                                    {{ $stats['total_items_adjusted'] }}
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-info shadow-info text-center rounded-circle">
                                                <i class="ni ni-box-2 text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Actions d'export --}}
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Période sélectionnée :</strong> 
                                Du {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} 
                                au {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>

                    {{-- Boutons d'export --}}
                    <div class="row mt-3">
                        <div class="col-12 text-end">
                            <a href="{{ route('inventory-adjustments.export', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" 
                               class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Exporter en CSV
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Initialiser les dates par défaut
    document.addEventListener('DOMContentLoaded', function() {
        const dateFrom = document.getElementById('date_from');
        const dateTo = document.getElementById('date_to');
        
        // Si les champs sont vides, mettre la date du mois en cours
        if (!dateFrom.value) {
            const firstDay = new Date();
            firstDay.setDate(1);
            dateFrom.value = firstDay.toISOString().split('T')[0];
        }
        
        if (!dateTo.value) {
            dateTo.value = new Date().toISOString().split('T')[0];
        }
    });
</script>
@endpush