@extends('layouts.app')

@section('title', 'Importer des Clients')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-upload me-2"></i>Importer des Clients</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                    <li class="breadcrumb-item active">Importer</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Téléverser un fichier</h5>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p class="fw-bold">L'importation a échoué en raison des erreurs suivantes :</p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('customers.handleImport') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="file" class="form-label">Choisir un fichier (CSV ou XLSX)</label>
                    <input class="form-control @error('file') is-invalid @enderror" type="file" id="file" name="file" required accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                    @error('file')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-1"></i> Lancer l'importation
                    </button>
                    {{-- You can create a route to download a template file --}}
                    <a href="#" class="btn btn-link">
                        <i class="fas fa-download me-1"></i> Télécharger le modèle
                    </a>
                </div>
            </form>
        </div>
        <div class="card-footer text-muted">
            <p class="mb-1"><strong>Instructions :</strong></p>
            <ul class="mb-0">
                <li>Le fichier doit être au format CSV ou XLSX et la première ligne doit contenir les en-têtes.</li>
                <li>Colonnes requises : <code>type</code>, et soit (<code>first_name</code>, <code>last_name</code>) pour un particulier, soit <code>company_name</code> pour une entreprise.</li>
                <li>La colonne <code>type</code> doit contenir 'individual' ou 'company'.</li>
            </ul>
        </div>
    </div>
</div>
@endsection