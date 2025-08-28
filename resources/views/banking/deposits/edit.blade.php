@extends('layouts.app')

@section('title', 'Modifier un Versement Bancaire')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Modifier le Versement #{{ $deposit->id }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('banking.deposits.update', $deposit->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="bank_account_id" class="form-label">Compte Bancaire <span class="text-danger">*</span></label>
                            <select class="form-select @error('bank_account_id') is-invalid @enderror" id="bank_account_id" name="bank_account_id" required>
                                <option value="">Sélectionner un compte</option>
                                @foreach($bankAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('bank_account_id', $deposit->bank_account_id) == $account->id ? 'selected' : '' }}>
                                        {{ $account->account_name }} ({{ $account->account_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('bank_account_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deposit_date" class="form-label">Date du Versement <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('deposit_date') is-invalid @enderror" id="deposit_date" name="deposit_date" value="{{ old('deposit_date', $deposit->deposit_date->format('Y-m-d')) }}" required>
                            @error('deposit_date ')
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="amount" class="form-label">Montant <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount', $deposit->amount) }}" required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $deposit->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror   
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fas fa-saveme-1"></i>Mettre à jour le Versement</button>
                        <a href="{{ route('banking.deposits.index') }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Annuler</a>
                    </form> 
                </div>
            </div>
        </div>  
    </div>
</div>
@endsection