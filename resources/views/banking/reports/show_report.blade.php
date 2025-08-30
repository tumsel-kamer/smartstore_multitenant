@extends('layouts.app')

@section('title', __('Détails de la réconciliation'))

@section('content')
<div class="container">
    <h1>{{ __('Réconciliation du :period', ['period' => $report->period]) }}</h1>

    <ul class="list-group">
        <li class="list-group-item"><strong>{{ __('Compte') }}:</strong> {{ $report->account->display_name }}</li>
        <li class="list-group-item"><strong>{{ __('Solde initial') }}:</strong> {{ number_format($report->initial_balance, 2, ',', ' ') }}</li>
        <li class="list-group-item"><strong>{{ __('Solde final') }}:</strong> {{ number_format($report->final_balance, 2, ',', ' ') }}</li>
        <li class="list-group-item"><strong>{{ __('Écart') }}:</strong> {{ number_format($report->difference, 2, ',', ' ') }}</li>
        <li class="list-group-item"><strong>{{ __('Date') }}:</strong> {{ $report->created_at->format('d/m/Y') }}</li>
    </ul>

    <a href="{{ route('banking.reports.index') }}" class="btn btn-secondary mt-3">
        <i class="fas fa-arrow-left"></i> {{ __('Retour') }}
    </a>
</div>
@endsection
