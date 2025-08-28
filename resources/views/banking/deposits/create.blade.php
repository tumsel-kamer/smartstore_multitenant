@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Enregistrer un nouveau versement</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('banking.deposits.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="bank_account_id" class="form-label">Compte bancaire <span class="text-danger">*</span></label>
                                <select class="form-control @error('bank_account_id') is-invalid @enderror" id="bank_account_id" name="bank_account_id" required>
                                    <option value="">Sélectionner un compte</option>
                                    @foreach($bankAccounts as $account)
                                        <option value="{{ $account->id }}" {{ old('bank_account_id') == $account->id ? 'selected' : '' }}>
                                            {{ $account->account_name }} ({{ $account->account_number }}) - {{ number_format($account->current_balance, 2, ',', ' ') }} FCFA
                                        </option>
                                    @endforeach
                                </select>
                                @error('bank_account_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="deposit_date" class="form-label">Date du versement <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('deposit_date') is-invalid @enderror" id="deposit_date" name="deposit_date" value="{{ old('deposit_date', date('Y-m-d')) }}" required>
                                @error('deposit_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="amount" class="form-label">Montant <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Enregistrer le versement</button>
                            <a href="{{ route('banking.deposits.index') }}" class="btn btn-secondary">Annuler</a>
                        </form> 
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

