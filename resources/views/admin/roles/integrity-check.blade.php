@extends('layouts.app')

@section('title', 'Diagnostic d\'Intégrité RBAC')

@section('content')
<div class="container-fluid py-4">
    <header class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">
            <i class="fas fa-shield-alt me-2"></i>Diagnostic d'Intégrité RBAC
        </h1>
        <div>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour aux Rôles
            </a>
        </div>
    </header>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-clipboard-check me-2"></i>Résultats de la Vérification
            </h5>
        </div>
        <div class="card-body">
            @if (empty($issues))
                <div class="alert alert-success text-center">
                    <i class="fas fa-check-circle fa-3x mb-3"></i>
                    <h4 class="alert-heading">Excellent !</h4>
                    <p class="mb-0">Aucun problème d'intégrité n'a été détecté entre votre configuration et la base de données.</p>
                </div>
            @else
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>{{ count($issues) }} problème(s) détecté(s).</strong> Il est recommandé de les corriger pour assurer la stabilité du système.
                </div>

                <div class="accordion" id="issuesAccordion">
                    @foreach ($issues as $index => $issue)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $index }}">
                                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}">
                                    @php
                                        $icon = match($issue['severity']) {
                                            'high' => 'fas fa-exclamation-circle text-danger',
                                            'medium' => 'fas fa-exclamation-triangle text-warning',
                                            'low' => 'fas fa-info-circle text-info',
                                            default => 'fas fa-question-circle'
                                        };
                                    @endphp
                                    <i class="{{ $icon }} me-2"></i>
                                    <strong>{{ $issue['type'] }}:</strong>&nbsp;{{ $issue['message'] }}
                                </button>
                            </h2>
                            <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#issuesAccordion">
                                <div class="accordion-body">
                                    <p><strong>Détails des éléments manquants :</strong></p>
                                    @if (!empty($issue['details']))
                                        <ul class="list-group">
                                            @foreach ($issue['details'] as $detail)
                                                <li class="list-group-item list-group-item-warning">
                                                    <code>{{ $detail }}</code>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-muted">Aucun détail spécifique.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
