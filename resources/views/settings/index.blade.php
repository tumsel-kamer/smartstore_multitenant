@extends('layouts.app')

@section('title', 'Paramètres')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0"><i class="fas fa-cogs me-2"></i>Paramètres</h1>
            <p class="text-muted mb-0">Gérez les configurations de votre application.</p>
        </div>
    </div>

    <div class="row">
        {{-- General Settings --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><i class="fas fa-store text-primary me-2"></i>Magasin</h5>
                    <p class="card-text text-muted">Configurez les informations de base de votre magasin, la devise, et les taxes.</p>
                    <a href="#" class="btn btn-outline-primary mt-auto disabled">Configurer</a>
                </div>
            </div>
        </div>

        {{-- System & Maintenance --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><i class="fas fa-server text-info me-2"></i>Système</h5>
                    <p class="card-text text-muted">Gérez le mode maintenance, le cache, et les paramètres système.</p>
                    <a href="#" class="btn btn-outline-info mt-auto disabled">Gérer</a>
                </div>
            </div>
        </div>

        {{-- Backups --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><i class="fas fa-database text-success me-2"></i>Sauvegardes</h5>
                    <p class="card-text text-muted">Gérez et téléchargez les sauvegardes de la base de données de l'application.</p>
                    <a href="{{ route('settings.backups') }}" class="btn btn-outline-success mt-auto">Accéder</a>
                </div>
            </div>
        </div>

        @can('gerer-utilisateurs-systeme')
        {{-- Roles & Permissions --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><i class="fas fa-user-shield text-warning me-2"></i>Rôles & Permissions</h5>
                    <p class="card-text text-muted">Définissez les rôles des utilisateurs et leurs permissions spécifiques.</p>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-warning mt-auto">Gérer les rôles</a>
                </div>
            </div>
        </div>
        @endcan

        {{-- Add other settings cards here as your application grows --}}
        {{-- Example:
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><i class="fas fa-paint-brush text-danger me-2"></i>Apparence</h5>
                    <p class="card-text text-muted">Personnalisez le thème, les couleurs et le logo de l'application.</p>
                    <a href="#" class="btn btn-outline-danger mt-auto disabled">Personnaliser</a>
                </div>
            </div>
        </div>
        --}}
    </div>
</div>
@endsection