@props([
    'action',
    'startDate',
    'endDate',
])

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-filter me-2"></i>Filtrer par Période
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ $action }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="start_date" class="form-label">Date de début</label>
                {{-- The controller should always pass startDate, but we add a fallback for robustness --}}
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ ($startDate ?? now()->startOfMonth())->format('Y-m-d') }}">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label">Date de fin</label>
                {{-- The controller should always pass endDate, but we add a fallback for robustness --}}
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ ($endDate ?? now()->endOfMonth())->format('Y-m-d') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i>Appliquer
                </button>
            </div>
            <div class="col-md-3">
                <div class="dropdown w-100">
                    <button class="btn btn-outline-secondary dropdown-toggle w-100" type="button" id="presetDateRanges" data-bs-toggle="dropdown" aria-expanded="false">
                        Périodes Prédéfinies
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="presetDateRanges">
                        <li><a class="dropdown-item @if($startDate->isSameDay(now()->subDays(6)) && $endDate->isSameDay(now())) active @endif"
                               href="{{ url($action) }}?start_date={{ now()->subDays(6)->format('Y-m-d') }}&end_date={{ now()->format('Y-m-d') }}">7 derniers jours</a></li>
                        <li><a class="dropdown-item @if($startDate->isSameDay(now()->subDays(29)) && $endDate->isSameDay(now())) active @endif"
                               href="{{ url($action) }}?start_date={{ now()->subDays(29)->format('Y-m-d') }}&end_date={{ now()->format('Y-m-d') }}">30 derniers jours</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item @if($startDate->isSameDay(now()->startOfMonth()) && $endDate->isSameDay(now()->endOfMonth())) active @endif"
                               href="{{ url($action) }}?start_date={{ now()->startOfMonth()->format('Y-m-d') }}&end_date={{ now()->endOfMonth()->format('Y-m-d') }}">Ce mois-ci</a></li>
                        <li><a class="dropdown-item @if($startDate->isSameDay(now()->subMonthNoOverflow()->startOfMonth()) && $endDate->isSameDay(now()->subMonthNoOverflow()->endOfMonth())) active @endif"
                               href="{{ url($action) }}?start_date={{ now()->subMonthNoOverflow()->startOfMonth()->format('Y-m-d') }}&end_date={{ now()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d') }}">Le mois dernier</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item @if($startDate->isSameDay(now()->startOfYear()) && $endDate->isSameDay(now()->endOfYear())) active @endif"
                               href="{{ url($action) }}?start_date={{ now()->startOfYear()->format('Y-m-d') }}&end_date={{ now()->endOfYear()->format('Y-m-d') }}">Cette année</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ url($action) }}">Réinitialiser (Défaut)</a></li>
                    </ul>
                </div>
            </div>
        </form>
    </div>
</div>