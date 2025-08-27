@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Détails de la dépense</h3>
                            <div>
                                <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-outline-light btn-sm me-2">
                                    <i class="fas fa-edit me-1"></i>Modifier
                                </a>
                                <a href="{{ route('expenses.index') }}" class="btn btn-outline-light btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i>Retour
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Informations principales -->
                            <div class="col-md-6">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations principales</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="fw-bold text-muted">Date</label>
                                            <p class="mb-1">{{ $expense->expense_date->format('d/m/Y') }}</p>
                                            <small class="text-muted">{{ $expense->expense_date->translatedFormat('l j F Y') }}</small>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="fw-bold text-muted">Catégorie</label>
                                            <p class="mb-0">
                                                @if($expense->expenseCategory)
                                                    <span class="badge" style="background-color: {{ $expense->expenseCategory->color }}">
                                                        <i class="{{ $expense->expenseCategory->icon }} me-1"></i>
                                                        {{ $expense->expenseCategory->name }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">Sans catégorie</span>
                                                @endif
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="fw-bold text-muted">Montant</label>
                                            <h4 class="text-primary mb-0">{{ number_format($expense->amount, 2) }} MAD</h4>
                                        </div>

                                        @if($expense->payment_method)
                                        <div class="mb-3">
                                            <label class="fw-bold text-muted">Mode de paiement</label>
                                            <p class="mb-0">
                                                @switch($expense->payment_method)
                                                    @case('cash')
                                                        <i class="fas fa-money-bill text-success me-1"></i>Espèces
                                                        @break
                                                    @case('card')
                                                        <i class="fas fa-credit-card text-info me-1"></i>Carte
                                                        @break
                                                    @case('bank_transfer')
                                                        <i class="fas fa-university text-primary me-1"></i>Virement
                                                        @break
                                                    @case('check')
                                                        <i class="fas fa-check text-warning me-1"></i>Chèque
                                                        @break
                                                    @default
                                                        {{ $expense->payment_method }}
                                                @endswitch
                                            </p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Détails supplémentaires -->
                            <div class="col-md-6">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-header bg-secondary text-white">
                                        <h5 class="mb-0"><i class="fas fa-list-ul me-2"></i>Détails supplémentaires</h5>
                                    </div>
                                    <div class="card-body">
                                        @if($expense->receipt_number)
                                        <div class="mb-3">
                                            <label class="fw-bold text-muted">Numéro de reçu</label>
                                            <p class="mb-0">
                                                <code>{{ $expense->receipt_number }}</code>
                                            </p>
                                        </div>
                                        @endif

                                        @if($expense->vendor_name)
                                        <div class="mb-3">
                                            <label class="fw-bold text-muted">Fournisseur</label>
                                            <p class="mb-0">{{ $expense->vendor_name }}</p>
                                        </div>
                                        @endif

                                        @if($expense->is_recurring)
                                        <div class="mb-3">
                                            <label class="fw-bold text-muted">Récurrence</label>
                                            <p class="mb-0">
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-redo me-1"></i>
                                                    @switch($expense->recurring_frequency)
                                                        @case('daily') Quotidienne @break
                                                        @case('weekly') Hebdomadaire @break
                                                        @case('monthly') Mensuelle @break
                                                        @case('yearly') Annuelle @break
                                                        @default {{ $expense->recurring_frequency }} @break
                                                    @endswitch
                                                </span>
                                            </p>
                                        </div>
                                        @endif

                                        @if($expense->tags && count($expense->tags) > 0)
                                        <div class="mb-3">
                                            <label class="fw-bold text-muted">Tags</label>
                                            <div>
                                                @foreach($expense->tags as $tag)
                                                    <span class="badge bg-light text-dark me-1">#{{ $tag }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif

                                        <div class="mb-0">
                                            <label class="fw-bold text-muted">Statut</label>
                                            <p class="mb-0">
                                                @if($expense->isRecent())
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-clock me-1"></i>Récente
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-history me-1"></i>Ancienne
                                                    </span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card border-0 bg-light">
                                    <div class="card-header bg-dark text-white">
                                        <h5 class="mb-0"><i class="fas fa-comment me-2"></i>Description</h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-0">{{ $expense->description }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes additionnelles -->
                        @if($expense->notes)
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="card border-0 bg-light">
                                    <div class="card-header bg-warning text-dark">
                                        <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Notes additionnelles</h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-0">{{ $expense->notes }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Informations système -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-light border">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="text-muted">
                                                <i class="fas fa-plus-circle me-1"></i>
                                                <strong>Créée le:</strong> {{ $expense->created_at->format('d/m/Y à H:i') }}
                                            </small>
                                        </div>
                                        <div class="col-md-6">
                                            @if($expense->updated_at != $expense->created_at)
                                                <small class="text-muted">
                                                    <i class="fas fa-edit me-1"></i>
                                                    <strong>Modifiée le:</strong> {{ $expense->updated_at->format('d/m/Y à H:i') }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                            <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-warning me-md-2">
                                <i class="fas fa-edit me-1"></i>Modifier
                            </a>
                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette dépense ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger me-md-2">
                                    <i class="fas fa-trash me-1"></i>Supprimer
                                </button>
                            </form>
                            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                                <i class="fas fa-list me-1"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection