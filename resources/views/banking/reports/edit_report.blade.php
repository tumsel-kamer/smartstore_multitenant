@extends('layouts.app')

@section('title', __('Modifier la réconciliation'))

@section('content')
<div class="container">
    <h1>{{ __('Modifier la réconciliation') }}</h1>

    <form method="POST" action="{{ route('banking.reports.update', $report) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="account_id" class="form-label">{{ __('Compte bancaire') }}</label>
            <select name="account_id" class="form-select">
                @foreach($bankAccounts as $account)
                    <option value="{{ $account->id }}" @selected($report->account_id == $account->id)>
                        {{ $account->display_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="period" class="form-label">{{ __('Période') }}</label>
            <input type="text" name="period" class="form-control" value="{{ old('period', $report->period) }}">
        </div>

        <div class="mb-3">
            <label for="initial_balance" class="form-label">{{ __('Solde initial') }}</label>
            <input type="number" step="0.01" name="initial_balance" class="form-control" 
                   value="{{ old('initial_balance', $report->initial_balance) }}">
        </div>

        <div class="mb-3">
            <label for="final_balance" class="form-label">{{ __('Solde final') }}</label>
            <input type="number" step="0.01" name="final_balance" class="form-control" 
                   value="{{ old('final_balance', $report->final_balance) }}">
        </div>

        <button type="submit" class="btn btn-primary">{{ __('Enregistrer') }}</button>
        <a href="{{ route('banking.reports.index') }}" class="btn btn-secondary">{{ __('Annuler') }}</a>
    </form>
</div>
@endsection
