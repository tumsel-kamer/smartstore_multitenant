@props([
    'accounts' => [],
    'action' => url()->current(),
])

<form method="GET" action="{{ $action }}" class="row g-3">
    @csrf

    <!-- Compte bancaire -->
    <div class="col-md-3">
        <label for="account_id" class="form-label">{{ __('Compte bancaire') }}</label>
        <select name="account_id" id="account_id" class="form-select">
            <option value="">{{ __('Tous les comptes') }}</option>
            @foreach($accounts as $account)
                <option value="{{ $account->id }}" @selected(request('account_id') == $account->id)>
                    {{ $account->display_name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Date début -->
    <div class="col-md-3">
        <label for="start_date" class="form-label">{{ __('Date de début') }}</label>
        <input type="date" name="start_date" id="start_date" 
               class="form-control"
               value="{{ old('start_date', request('start_date')) }}">
    </div>

    <!-- Date fin -->
    <div class="col-md-3">
        <label for="end_date" class="form-label">{{ __('Date de fin') }}</label>
        <input type="date" name="end_date" id="end_date" 
               class="form-control"
               value="{{ old('end_date', request('end_date')) }}">
    </div>

    <!-- Bouton filtrer -->
    <div class="col-md-3 d-flex align-items-end">
        <button type="submit" class="btn btn-success w-100">
            <i class="fas fa-filter me-1"></i> {{ __('Filtrer') }}
        </button>
    </div>
</form>
