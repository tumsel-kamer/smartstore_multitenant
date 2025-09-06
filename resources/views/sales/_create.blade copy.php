@extends('layouts.app')

@section('title', 'Créer une vente')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2 mb-0">Nouvelle vente</h1>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Retour à la liste
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form id="sale-form" method="POST" action="{{ route('sales.store') }}" 
                          data-search-url="{{ route('sales.search-products') }}">
                        @csrf
                        @include('sales.partials.form')
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-outline-info" onclick="window.unifiedSalesManager?.saveDraft()">
                                        <i class="bi bi-save"></i> Sauvegarder brouillon
                                    </button>
                                    <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                                        Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Enregistrer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/unified_sales_manager.js') }}"></script>
@endpush