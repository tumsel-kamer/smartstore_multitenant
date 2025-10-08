<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <a href="{{ route('receivables.show', $receivable) }}" class="text-decoration-none text-muted me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Modifier la Créance {{ $receivable->reference }}
            </h2>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form action="{{ route('receivables.update', $receivable) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Informations de la Créance</h5>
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
                                            <i class="fas fa-info-circle"></i> 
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
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('receivables.show', $receivable) }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Enregistrer les Modifications
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>