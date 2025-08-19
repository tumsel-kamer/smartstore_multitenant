@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <h1 class="mb-4">Tableau de bord</h1>

    <!-- Stat Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <x-stat-card
                title="Ventes (Aujourd'hui)"
                :value="$salesTodayCount . ' (' . number_format($salesTodayValue, 0, ',', ' ') . ' FCFA)'"
                icon="fa-calendar-day"
                color="primary"
            />
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <x-stat-card
                title="Ventes (Ce mois-ci)"
                :value="$salesThisMonthCount . ' (' . number_format($salesThisMonthValue, 0, ',', ' ') . ' FCFA)'"
                icon="fa-calendar-alt"
                color="success"
            />
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <x-stat-card
                title="Retours (Aujourd'hui)"
                :value="$returnsTodayCount"
                icon="fa-undo"
                color="info"
            />
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <x-stat-card
                title="Retours (Ce mois-ci)"
                :value="$returnsThisMonthCount"
                icon="fa-undo-alt"
                color="warning"
            />
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <div class="col-lg-7 mb-4">
            @include('dashboard.widgets.recent-sales', ['recentSales' => $recentSales])
        </div>
        <div class="col-lg-5 mb-4">
            @include('dashboard.widgets.top-selling-products', ['topSellingProducts' => $topSellingProducts])
        </div>
    </div>
</div>
@endsection

