<?php

use App\Models\OrderReturn; // This line is already present, no change needed here.
use App\Enums\OrderReturnStatusEnum;

// Définir les classes de badge pour les statuts
$statusBadges = [
    OrderReturnStatusEnum::PENDING->value => 'badge-warning',
    OrderReturnStatusEnum::PROCESSING->value => 'badge-info',
    OrderReturnStatusEnum::COMPLETED->value => 'badge-success',
    OrderReturnStatusEnum::REJECTED->value => 'badge-danger',
    OrderReturnStatusEnum::CANCELLED->value => 'badge-secondary',
];

// Définir les icônes pour les types de retour
$returnTypeIcons = [
    'refund' => 'fas fa-undo',
    'exchange' => 'fas fa-exchange-alt',
    'store_credit' => 'fas fa-receipt',
];
?>

<div class="table-responsive">
    <table class="table table-bordered table-hover table-sm">
        <thead class="thead-light">
            <tr>
                <th>#</th>
                <th>Commande</th>
                <th>Client</th>
                <th>Date de retour</th>
                <th>Type</th>
                <th>Statut</th>
                <th class="text-right">Montant</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($returns as $return)
                <tr>
                    <td>{{ $return->return_number }}</td>
                    <td>
                        <a href="{{ route('orders.show', $return->order->id) }}">
                            {{ $return->order->order_number }}
                        </a>
                    </td>
                    <td>{{ $return->customer->name }}</td>
                    <td>{{ $return->return_date->format('d/m/Y') }}</td>
                    <td>
                        <i class="{{ $returnTypeIcons[$return->return_type] ?? 'fas fa-question-circle' }} mr-1"></i>
                        {{ $return->return_type_label }}
                    </td>
                    <td>
                        <span class="badge {{ $statusBadges[$return->status->value] ?? 'badge-secondary' }}">
                            {{ $return->status->label() }}
                        </span>
                    </td>
                    <td class="text-right">{{ number