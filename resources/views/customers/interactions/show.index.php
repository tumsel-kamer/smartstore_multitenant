@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h1 class="page-title">{{ $interaction->subject }}</h1>
                <div class="page-subtitle">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Accueil</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.show', $customer) }}">{{ $customer->display_name }}</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.interactions.index', $customer) }}">Interactions</a></li>
                            <li class="breadcrumb-item active">{{ Str::limit($interaction->subject, 30) }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="page-actions">
                    <a href="{{ route('customers.interactions.edit', [$customer, $interaction]) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>
                        Modifier
                    </a>
                    <a href="{{ route('customers.interactions.index', $customer) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Détails de l'interaction</h3>
                    <div class="card-actions">
                        @php
                            $statusClasses = [
                                'pending' => 'bg-warning',
                                'completed' => 'bg-success', 
                                'cancelled' => 'bg-danger'
                            ];
                            $priorityClasses = [
                                'low' => 'bg-light text-dark',
                                'normal' => 'bg-info',
                                'high' => 'bg-warning',
                                'urgent' => 'bg-danger'
                            ];
                        @endphp
                        <span class="badge {{ $statusClasses[$interaction->status] ?? 'bg-secondary' }}">
                            {{ ucfirst($interaction->status) }}
                        </span>
                        <span class="badge {{ $priorityClasses[$interaction->priority] ?? 'bg-secondary' }} ms-1">
                            {{ ucfirst($interaction->priority) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Type d'interaction</h6>
                            @php
                                $typeIcons = [
                                    'call' => 'fa-phone text-primary',
                                    'email' => 'fa-envelope text-info',
                                    'meeting' => 'fa-users text-success',
                                    'visit' => 'fa-map-marker-alt text-warning',
                                    'quote' => 'fa-file-invoice-dollar text-purple',
                                    'complaint' => 'fa-exclamation-triangle text-danger',
                                    'support' => 'fa-life-ring text-teal',
                                    'follow_up' => 'fa-arrow-right text-orange',
                                    'other' => 'fa-dot-circle text-secondary'
                                ];
                                $typeLabels = [
                                    'call' => 'Appel téléphonique',
                                    'email' => 'Email',
                                    'meeting' => 'Réunion',
                                    'visit' => 'Visite',
                                    'quote' => 'Devis',
                                    'complaint' => 'Réclamation',
                                    'support' => 'Support technique',
                                    'follow_up' => 'Suivi',
                                    'other' => 'Autre'
                                ];
                            @endphp
                            <p class="mb-0">
                                <i class="fas {{ $typeIcons[$interaction->type] ?? 'fa-dot-circle text-secondary' }} me-2"></i>
                                {{ $typeLabels[$interaction->type] ?? ucfirst($interaction->type) }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Date d'interaction</h6>
                            <p class="mb-0">{{ $interaction->interaction_date->format('d/m/Y à H:i') }}</p>
                        </div>
                    </div>

                    @if($interaction->duration_minutes)
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-1">Durée</h6>
                                <p class="mb-0">
                                    {{ $interaction->duration_minutes }} minute{{ $interaction->duration_minutes > 1 ? 's' : '' }}
                                    @if($interaction->duration_minutes >= 60)
                                        ({{ floor($interaction->duration_minutes / 60) }}h {{ $interaction->duration_minutes % 60 }}min)
                                    @endif
                                </p>
                            </div>
                            @if($interaction->follow_up_date)
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-1">Date de suivi</h6>
                                    <p class="mb-0">
                                        {{ $interaction->follow_up_date->format('d/m/Y') }}
                                        @if($interaction->follow_up_date->isPast() && $interaction->status === 'pending')
                                            <span class="badge bg-danger ms-1">En retard</span>
                                        @endif
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Description</h6>
                        <div class="border rounded p-3 bg-light">
                            {!! nl2br(e($interaction->description)) !!}
                        </div>
                    </div>

                    @if($interaction->outcome)
                        <div class="mb-4">
                            <h6 class="text-muted mb-2">Résultat</h6>
                            <div class="border rounded p-3 bg-light">
                                {!! nl2br(e($interaction->outcome)) !!}
                            </div>
                        </div>
                    @endif

                    @if($interaction->next_action)
                        <div class="mb-4">
                            <h6 class="text-muted mb-2">Prochaine action</h6>
                            <div class="border rounded p-3 bg-warning-light">
                                {!! nl2br(e($interaction->next_action)) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informations du client</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar bg-primary text-white me-3">
                            {{ strtoupper(substr($customer->display_name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="fw-bold">{{ $customer->display_name }}</div>
                            <div class="text-muted small">{{ $customer->customer_code }}</div>
                        </div>
                    </div>
                    
                    @if($customer->email)
                        <div class="mb-2">
                            <i class="fas fa-envelope text-muted me-2"></i>
                            <a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                        </div>
                    @endif
                    
                    @if($customer->phone)
                        <div class="mb-2">
                            <i class="fas fa-phone text-muted me-2"></i>
                            <a href="tel:{{ $customer->phone }}">{{ $customer->phone }}</a>
                        </div>
                    @endif
                    
                    @if($customer->group)
                        <div class="mb-2">
                            <i class="fas fa-users text-muted me-2"></i>
                            {{ $customer->group->name }}
                        </div>
                    @endif
                    
                    <div class="mt-3 pt-3 border-top">
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-user me-1"></i>
                            Voir le client
                        </a>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Informations système</h3>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <strong>Créé par:</strong> {{ $interaction->user->name ?? 'N/A' }}
                    </div>
                    <div class="mb-2">
                        <strong>Date de création:</strong> {{ $interaction->created_at->format('d/m/Y H:i') }}
                    </div>
                    @if($interaction->updated_at != $interaction->created_at)
                        <div class="mb-2">
                            <strong>Dernière modification:</strong> {{ $interaction->updated_at->format('d/m/Y H:i') }}
                        </div>
                    @endif
                </div>
            </div>

            @if($interaction->status === 'pending' && $interaction->follow_up_date)
                <div class="card mt-3 border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="card-title">Suivi requis</h3>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            Cette interaction nécessite un suivi le 
                            <strong>{{ $interaction->follow_up_date->format('d/m/Y') }}</strong>
                        </p>
                        @if($interaction->follow_up_date->isPast())
                            <div class="alert alert-danger mb-2">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Le suivi est en retard !
                            </div>
                        @endif
                        @if($interaction->next_action)
                            <div class="small text-muted">
                                <strong>Action prévue:</strong> {{ Str::limit($interaction->next_action, 100) }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.bg-warning-light {
    background-color: #fff3cd !important;
}
.avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
</style>
@endsection