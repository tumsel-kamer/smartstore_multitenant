@extends('layouts.app')

@section('title', 'Tableau de Bord')

@section('content')
<div class="container-fluid py-4">
    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0">
                <i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord
            </h1>
            <p class="text-muted mb-0">Bienvenue, {{ $user->name }} ! Voici un aperçu de votre activité.</p>
        </div>
        @if($isCachedData)
            <div class="alert alert-warning px-3 py-2 mb-0" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <small>Les données sont en cours de rafraîchissement. Affichage d'une vue simplifiée.</small>
            </div>
        @endif
    </div>

    <div class="row">
        <!-- Main Content Column -->
        <div class="col-lg-8">
            {{-- Placeholder for Financial Stats --}}
            @if(isset($financialStats))
                {{-- You can create a partial for this, e.g., @include('dashboard.partials._financial-stats', ['stats' => $financialStats]) --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header">Statistiques Financières</div>
                    <div class="card-body">Contenu des statistiques financières...</div>
                </div>
            @endif

            {{-- Placeholder for Sales Chart --}}
            @if(isset($salesChartData))
                <div class="card shadow-sm mb-4">
                    <div class="card-header">Graphique des Ventes</div>
                    <div class="card-body">Contenu du graphique des ventes...</div>
                </div>
            @endif
        </div>

        <!-- Sidebar Column -->
        <div class="col-lg-4">
            {{-- Include the Quick Stats partial --}}
            @if(isset($quickStats))
                @include('dashboard.partials._quick-stats', ['stats' => $quickStats])
            @else
                <p>Statistiques rapides non disponibles.</p>
            @endif

            {{-- You can add other sidebar widgets here, like recent orders or top products --}}
        </div>
    </div>
</div>
@endsection