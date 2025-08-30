@extends('layouts.app')

@section('title', 'Créer une vente')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-6">Nouvelle vente</h1>

    <form method="POST" action="{{ route('sales.store') }}">
        @csrf
        @include('sales.partials.form')
        <button type="submit" class="btn btn-primary mt-4">Enregistrer</button>
    </form>
</div>
@endsection

@push('scripts')
    @vite('resources/js/sales.js')
@endpush
