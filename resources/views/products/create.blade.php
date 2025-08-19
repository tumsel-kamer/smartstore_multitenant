@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h1 class="h4 mb-0">Ajouter un Nouveau Produit</h1>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.store') }}" method="POST">
                        @include('products._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
