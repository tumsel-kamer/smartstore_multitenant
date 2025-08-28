@extends('layouts.app')

@section('title', __('Détails de la Dépense'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Détails de la Dépense') }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-arrow-left"></i> {{ __('Retour à la liste') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-4">{{ __('Date') }}</dt>
                                <dd class="col-sm-8">{{ $expense->expense_date->format('d/m/Y') }}</dd>

                                <dt class="col-sm-4">{{ __('Catégorie') }}</dt>
                                <dd class="col-sm-8">{{ $expense->expenseCategory->name }}</dd>

                                <dt class="col-sm-4">{{ __('Montant') }}</dt>
                                <dd class="col-sm-8">{{ number_format($expense->amount, 2) }}</dd>

                                <dt class="col-sm-4">{{ __('Description') }}</dt>
                                <dd class="col-sm-8">{{ $expense->description }}</dd>

                                <dt class="col-sm-4">{{ __('Fournisseur') }}</dt>
                                <dd class="col-sm-8">{{ $expense->vendor_name ?? __('N/A') }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-4">{{ __('Méthode de paiement') }}</dt>
                                <dd class="col-sm-8">{{ $expense->payment_method ?? __('N/A') }}</dd>

                                <dt class="col-sm-4">{{ __('N° de reçu') }}</dt>
                                <dd class="col-sm-8">{{ $expense->receipt_number ?? __('N/A') }}</dd>

                                <dt class="col-sm-4">{{ __('Récurrente') }}</dt>
                                <dd class="col-sm-8">{{ $expense->is_recurring ? 'Oui' : 'Non' }}</dd>

                                @if($expense->is_recurring)
                                <dt class="col-sm-4">{{ __('Fréquence') }}</dt>
                                <dd class="col-sm-8">{{ $expense->recurring_frequency }}</dd>
                                @endif

                                <dt class="col-sm-4">{{ __('Notes') }}</dt>
                                <dd class="col-sm-8">{{ $expense->notes ?? __('Aucune') }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection