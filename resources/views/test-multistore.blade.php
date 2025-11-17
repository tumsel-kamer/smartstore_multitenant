{{-- resources/views/test-multistore.blade.php --}}
@extends('layouts.app')

@section('title', 'Test Système Multimagasin')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>🧪 Test Système Multimagasin</h1>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
            </div>

            {{-- Informations utilisateur --}}
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informations Utilisateur</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            @foreach($stats as $label => $value)
                            <tr>
                                <th class="w-50">{{ $label }}</th>
                                <td>
                                    @if(is_bool($value))
                                        <span class="badge bg-{{ $value ? 'success' : 'secondary' }}">
                                            {{ $value ? 'Oui' : 'Non' }}
                                        </span>
                                    @else
                                        {{ $value }}
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Détails du magasin --}}
            @if($store)
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-store me-2"></i>Détails du Magasin Actif</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Informations générales</h6>
                            <ul class="list-unstyled">
                                <li><strong>ID:</strong> {{ $store->id }}</li>
                                <li><strong>Nom:</strong> {{ $store->name }}</li>
                                <li><strong>Adresse:</strong> {{ $store->address ?? 'N/A' }}</li>
                                <li><strong>Téléphone:</strong> {{ $store->phone ?? 'N/A' }}</li>
                                <li><strong>Email:</strong> {{ $store->email ?? 'N/A' }}</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Paramètres</h6>
                            <ul class="list-unstyled">
                                <li><strong>Devise:</strong> {{ $store->currency }} ({{ $store->currency_symbol }})</li>
                                <li><strong>Taux TVA:</strong> {{ $store->tax_rate }}%</li>
                                <li><strong>Numéro fiscal:</strong> {{ $store->tax_number ?? 'N/A' }}</li>
                                <li><strong>Statut:</strong> 
                                    <span class="badge bg-{{ $store->is_active ? 'success' : 'danger' }}">
                                        {{ $store->is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    @if($store->logo)
                    <div class="mt-3">
                        <h6>Logo</h6>
                        <img src="{{ asset($store->logo) }}" alt="{{ $store->name }}" style="max-height: 100px;">
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Test des scopes --}}
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Test des Scopes Automatiques</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Les scopes automatiques filtrent les données selon le magasin de l'utilisateur.
                        Les administrateurs avec la permission "voir-tous-magasins" voient tout.
                    </p>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h3 class="text-primary">{{ $stats['Sales (scope auto)'] }}</h3>
                                    <p class="mb-0">Ventes (filtrées)</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h3 class="text-warning">{{ $stats['Products (scope auto)'] }}</h3>
                                    <p class="mb-0">Produits (filtrés)</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h3 class="text-info">{{ $stats['Customers (scope auto)'] }}</h3>
                                    <p class="mb-0">Clients (filtrés)</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h3 class="text-secondary">{{ $stats['Sales (tous magasins)'] }}</h3>
                                    <p class="mb-0">Ventes (tous)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions disponibles --}}
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Actions Disponibles</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('stores.index') }}" class="btn btn-primary btn-block w-100">
                                <i class="fas fa-store me-2"></i>Voir tous les magasins
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('sales.index') }}" class="btn btn-success btn-block w-100">
                                <i class="fas fa-shopping-cart me-2"></i>Voir les ventes
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('products.index') }}" class="btn btn-warning btn-block w-100">
                                <i class="fas fa-box me-2"></i>Voir les produits
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Instructions --}}
            <div class="alert alert-info mt-4">
                <h6><i class="fas fa-info-circle me-2"></i>Instructions de test</h6>
                <ol class="mb-0">
                    <li>Vérifiez que les données affichées correspondent bien à votre magasin</li>
                    <li>Essayez de changer de magasin via le menu</li>
                    <li>Vérifiez que les compteurs changent après le changement</li>
                    <li>Testez avec un compte admin pour voir tous les magasins</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection