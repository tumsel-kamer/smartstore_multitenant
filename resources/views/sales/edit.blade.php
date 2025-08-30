@extends('layouts.app')

@section('title', 'Modifier la vente #'. $sale->id)

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-6">Modifier la vente #{{ $sale->id }}</h1>

    <form method="POST" action="{{ route('sales.update', $sale) }}">
        @csrf
        @method('PUT')
        @include('sales.partials.form')
        <button type="submit" class="btn btn-primary mt-4">Mettre à jour</button>
    </form>
</div>
@endsection

@push('scripts')
    @vite('resources/js/sales.js')
@endpush
