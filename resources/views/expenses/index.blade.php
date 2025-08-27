@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Dépenses</h1>
            <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Ajouter une dépense
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Liste des dépenses</h5>
            </div>
            <div class="card-body">
                @if ($expenses->isEmpty())
                    <div class="alert alert-info mb-0" role="alert">
                        Aucune dépense enregistrée pour le moment.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Date</th>
                                    <th scope="col">Catégorie</th>
                                    <th scope="col">Montant</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expenses as $expense)
                                    <tr>
                                        <td>{{ $expense->expense_date->format('d/m/Y') }}</td>
                                        <td>{{ $expense->category->name ?? 'N/A' }}</td>
                                        <td>{{ number_format($expense->amount, 2) }} MAD</td>
                                        <td>{{ $expense->description }}</td>
                                        <td>
                                            <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-sm btn-outline-primary me-2" title="Modifier cette dépense">
                                                <i class="fas fa-edit"></i>
                                                Modifier
                                            </a>

                                            <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer cette dépense">
                                                    <i class="fas fa-trash-alt"></i>
                                                    Supprimer
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            <x-pagination-links :paginator="$expenses" />
        </div>
    </div>
@endsection