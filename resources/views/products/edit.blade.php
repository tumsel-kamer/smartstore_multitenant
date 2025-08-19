@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h1 class="h4 mb-0">Modifier le Produit : {{ $product->name }}</h1>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.update', $product) }}" method="POST">
                        @method('PUT')
                        @include('products._form', ['product' => $product])
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
