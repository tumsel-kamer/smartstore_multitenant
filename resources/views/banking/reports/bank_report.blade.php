@extends('layouts.app')

@section('title', __('Historique des Réconciliations'))

@section('content')
<div class="container-fluid">
    <div class="container">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>
                <i class="fas fa-history me-2"></i>
                {{ __('Historique des Réconciliations') }}
            </h1>
            <a href="{{ route('banking.reconciliation.index') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left me-1"></i>
                {{ __('Retour à la réconciliation') }}
            </a>
        </div>

        <!-- Filtres -->
        <div class="card mb-4">
            <div class="card-body">
                <x-filter-form :accounts="$bankAccounts" :action="route('banking.reports.index')" />
            </div>
        </div>

       <x-data-table 
            :headers="[
                'account' => __('Compte'),
                'period' => __('Période'),
                'initial_balance' => __('Solde initial'),
                'final_balance' => __('Solde final'),
                'difference' => __('Écart'),
                'created_at' => __('Date')
            ]" 
            :rows="$reconciliations"
            :format="function($row, $key) {
                switch ($key) {
                    case 'account':
                        return $row->account->display_name;
                    case 'initial_balance':
                    case 'final_balance':
                    case 'difference':
                        return number_format($row->$key, 2, ',', ' ');
                    case 'created_at':
                        return $row->created_at->format('d/m/Y');
                    default:
                        return $row->$key ?? '';
                }
            }"
            :actions="[
                'show' => 'banking.reports.show',
                'edit' => 'banking.reports.edit',
                'delete' => 'banking.reports.destroy',
            ]"
        />

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $reconciliations->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
