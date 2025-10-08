<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <a href="{{ route('receivables.index') }}" class="text-decoration-none text-muted me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Nouvelle Créance
            </h2>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form action="{{ route('receivables.store') }}" method="POST">
                        @csrf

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
                                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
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

                                {{-- Vente liée (optionnel) --}}
                                <div class="mb-3">
                                    <label class="form-label">Vente Liée (Optionnel)</label>
                                    <select name="sale_id" class="form-select @error('sale_id') is-invalid @enderror">
                                        <option value="">Aucune vente liée</option>
                                        @foreach($sales as $sale)
                                            <option value="{{ $sale->id }}" {{ old('sale_id') == $sale->id ? 'selected' : '' }}>
                                                {{ $sale->reference }} - {{ $sale->customer->name }} 
                                                ({{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('sale_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Vous pouvez lier cette créance à une vente existante</small>
                                </div>

                                {{-- Montant --}}
                                <div class="mb-3">
                                    <label class="form-label">Montant Total <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="total_amount" class="form-control @error('total_amount') is-invalid @enderror" 
                                               required min="1" step="0.01" value="{{ old('total_amount') }}" placeholder="0">
                                        <span class="input-group-text">FCFA</span>
                                        @error('total_amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    {{-- Date d'émission --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Date d'Émission <span class="text-danger">*</span></label>
                                        <input type="date" name="issue_date" class="form-control @error('issue_date') is-invalid @enderror" 
                                               required value="{{ old('issue_date', date('Y-m-d')) }}">
                                        @error('issue_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Date d'échéance --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Date d'Échéance <span class="text-danger">*</span></label>
                                        <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" 
                                               required value="{{ old('due_date', date('Y-m-d', strtotime('+30 days'))) }}">
                                        @error('due_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                              rows="3" placeholder="Description de la créance...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Notes --}}
                                <div class="mb-3">
                                    <label class="form-label">Notes Internes</label>
                                    <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                              rows="2" placeholder="Notes internes (non visibles par le client)...">{{ old('notes') }}</textarea>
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
                                    <a href="{{ route('receivables.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Créer la Créance
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Auto-remplir le montant si une vente est sélectionnée
        document.querySelector('select[name="sale_id"]').addEventListener('change', function() {
            if (this.value) {
                const option = this.options[this.selectedIndex];
                const text = option.text;
                const amountMatch = text.match(/\(([\d\s]+) FCFA\)/);
                
                if (amountMatch) {
                    const amount = amountMatch[1].replace(/\s/g, '');
                    document.querySelector('input[name="total_amount"]').value = amount;
                }
            }
        });

        // Validation: la date d'échéance doit être après la date d'émission
        const issueDate = document.querySelector('input[name="issue_date"]');
        const dueDate = document.querySelector('input[name="due_date"]');

        dueDate.addEventListener('change', function() {
            if (issueDate.value && dueDate.value) {
                if (new Date(dueDate.value) < new Date(issueDate.value)) {
                    alert('La date d\'échéance doit être postérieure à la date d\'émission');
                    dueDate.value = '';
                }
            }
        });
    </script>
    @endpush
</x-app-layout>