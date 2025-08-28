@extends('layouts.app')

@section('title', 'Détails du Versement Bancaire')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails du Versement Bancaire</h1>
        <a href="{{ route('banking.deposits.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour à la liste
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informations sur le Versement #{{ $deposit->id }}</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Compte Bancaire:</strong> {{ $deposit->bankAccount->account_name ?? 'N/A' }}</p>
                    <p><strong>Date du Versement:</strong> {{ $deposit->deposit_date->format('d/m/Y') }}</p>
                    <p><strong>Montant:</strong> {{ number_format($deposit->amount, 2) }} FCFA</p>
                    <p><strong>Méthode de Versement:</strong> {{ $deposit->payment_method }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Référence:</strong> {{ $deposit->reference_number ?? 'N/A' }}</p>
                    <p><strong>Description:</strong> {{ $deposit->description ?? 'N/A' }}</p>
                    <p><strong>Créé le:</strong> {{ $deposit->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Dernière mise à jour:</strong> {{ $deposit->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
                <a href="{{ route('banking.deposits.edit', $deposit->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Modifier
                </a>
                <form action="{{ route('banking.deposits.destroy', $deposit->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce versement ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-1"></i> Supprimer
                    </button>
                </form> 
            </div>
        </div>
    </div>
</div>
@endsection 