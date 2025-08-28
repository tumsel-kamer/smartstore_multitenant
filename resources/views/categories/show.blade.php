@extends('layouts.app')

@section('title', __('Détails de la Catégorie'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Détails de la Catégorie') }}: {{ $category->name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('categories.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-arrow-left"></i> {{ __('Retour à la liste') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-4">{{ __('Nom') }}</dt>
                                <dd class="col-sm-8">{{ $category->name }}</dd>

                                <dt class="col-sm-4">{{ __('Description') }}</dt>
                                <dd class="col-sm-8">{{ $category->description ?? __('Aucune description') }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-4">{{ __('Nombre de produits') }}</dt>
                                <dd class="col-sm-8">{{ $category->products->count() }}</dd>

                                <dt class="col-sm-4">{{ __('Créé le') }}</dt>
                                <dd class="col-sm-8">{{ $category->created_at->format('d/m/Y H:i') }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection