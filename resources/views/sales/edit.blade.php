@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier les Notes pour la Vente #{{ $sale->id }}</h1>

    <form action="{{ route('sales.update', $sale->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label for="notes" class="form-label">Notes de la Vente</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="5">{{ old('notes', $sale->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Enregistrer les Modifications</button>
                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-secondary">Annuler</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection