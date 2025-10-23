@extends('layouts.app')

@section('title', 'Modifier la créance #'. $receivable->reference)

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                Modifier la créance {{ $receivable->reference }}
            </h1>
            <small class="text-muted">Mettre à jour les informations de la créance</small>
        </div>
        <div class="btn-group">
            <a href="{{ route('receivables.show', $receivable) }}" class="btn btn-outline-info">
                <i class="bi bi-eye"></i> Voir
            </a>
            <a href="{{ route('receivables.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour à la liste
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('receivables.update', $receivable) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-info-circle"></i> Informations de la Créance
                        </h6>
                    </div>
                    <div class="card-body">
                        {{-- Client --}}
                        <div class="mb-3">
                            <label class="form-label">Client <span class="text-danger">*</span></label>
                            <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                                <option value="">Sélectionner un client...</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" 
                                        {{ (old('customer_id', $receivable->customer_id) == $customer->id) ? 'selected' : '' }}>
                                        {{ $customer->name }} 
                                        @if($customer->phone)
                                            - {{ $customer->phone }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Vente liée --}}
                        <div class="mb-3">
                            <label class="form-label">Vente Liée (Optionnel)</label>
                            <select name="sale_id" class="form-select @error('sale_id') is-invalid @enderror">
                                <option value="">Aucune vente liée</option>
                                @foreach($sales as $sale)
                                    <option value="{{ $sale->id }}" 
                                        {{ (old('sale_id', $receivable->sale_id) == $sale->id) ? 'selected' : '' }}>
                                        {{ $sale->reference }} - {{ $sale->customer->name }} 
                                        ({{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA)
                                    </option>
                                @endforeach
                            </select>
                            @error('sale_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Montant --}}
                        <div class="mb-3">
                            <label class="form-label">Montant Total <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="total_amount" 
                                       class="form-control @error('total_amount') is-invalid @enderror" 
                                       required min="1" step="0.01" 
                                       value="{{ old('total_amount', $receivable->total_amount) }}">
                                <span class="input-group-text">FCFA</span>
                                @error('total_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @if($receivable->paid_amount > 0)
                                <small class="text-info">
                                    <i class="bi bi-info-circle"></i> 
                                    {{ number_format($receivable->paid_amount, 0, ',', ' ') }} FCFA déjà payés
                                </small>
                            @endif
                        </div>

                        <div class="row">
                            {{-- Date d'émission --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date d'Émission <span class="text-danger">*</span></label>
                                <input type="date" name="issue_date" 
                                       class="form-control @error('issue_date') is-invalid @enderror" 
                                       required value="{{ old('issue_date', $receivable->issue_date->format('Y-m-d')) }}">
                                @error('issue_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Date d'échéance --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date d'Échéance <span class="text-danger">*</span></label>
                                <input type="date" name="due_date" 
                                       class="form-control @error('due_date') is-invalid @enderror" 
                                       required value="{{ old('due_date', $receivable->due_date->format('Y-m-d')) }}">
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="3">{{ old('description', $receivable->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Notes --}}
                        <div class="mb-3">
                            <label class="form-label">Notes Internes</label>
                            <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                      rows="2">{{ old('notes', $receivable->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('receivables.show', $receivable) }}" class="btn btn-outline-secondary">
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> Mettre à jour
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            @if($receivable->payments->count() > 0)
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-info-circle"></i> Informations sur la créance
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Date de création:</strong> {{ $receivable->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Dernière modification:</strong> {{ $receivable->updated_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Statut actuel:</strong> 
                                @switch($receivable->status)
                                    @case('pending')
                                        <span class="badge bg-warning">En attente</span>
                                        @break
                                    @case('partial')
                                        <span class="badge bg-info">Partiellement payé</span>
                                        @break
                                    @case('paid')
                                        <span class="badge bg-success">Payé</span>
                                        @break
                                    @case('overdue')
                                        <span class="badge bg-danger">En retard</span>
                                        @break
                                    @case('cancelled')
                                        <span class="badge bg-secondary">Annulé</span>
                                        @break
                                @endswitch
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Nombre de paiements:</strong> {{ $receivable->payments->count() }}</p>
                            <p><strong>Montant total:</strong> {{ number_format($receivable->total_amount ?? 0, 0, ',', ' ') }} FCFA</p>
                            <p><strong>Montant payé:</strong> {{ number_format($receivable->paid_amount ?? 0, 0, ',', ' ') }} FCFA</p>
                            <p><strong>Reste à payer:</strong> <span class="text-danger fw-bold">{{ number_format($receivable->remaining_amount ?? 0, 0, ',', ' ') }} FCFA</span></p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection