@extends('layouts.app')

@section('title', 'Groupes de Clients')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-users-cog me-2"></i>Groupes de Clients</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                    <li class="breadcrumb-item active">Groupes de Clients</li>
                </ol>
            </nav>
        </div>
        @can('create-customers')
        <div>
            <a href="{{ route('customers.groups.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Créer un groupe
            </a>
        </div>
        @endcan
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Liste des groupes</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        @php
                            $sort_icon = function($column) use ($sortBy, $sortOrder) {
                                return $sortBy === $column ? 
                                    ($sortOrder === 'asc' ? '<i class="fas fa-sort-up"></i>' : '<i class="fas fa-sort-down"></i>') : 
                                    '<i class="fas fa-sort text-muted"></i>';
                            };
                            
                            $sort_url = function($column) use ($sortBy, $sortOrder) {
                                $newSortOrder = ($sortBy === $column && $sortOrder === 'asc') ? 'desc' : 'asc';
                                return route('customers.groups.index', array_merge(
                                    request()->except(['sort_by', 'sort_order', 'page']),
                                    ['sort_by' => $column, 'sort_order' => $newSortOrder]
                                ));
                            };
                        @endphp
                        <tr>
                            <th scope="col">
                                <a href="{{ $sort_url('name') }}" class="text-decoration-none text-dark">Nom {!! $sort_icon('name') !!}</a>
                            </th>
                            <th scope="col">Description</th>
                            <th scope="col" class="text-center">
                                <a href="{{ $sort_url('customers_count') }}" class="text-decoration-none text-dark">Clients {!! $sort_icon('customers_count') !!}</a>
                            </th>
                            <th scope="col" class="text-center">
                                <a href="{{ $sort_url('is_active') }}" class="text-decoration-none text-dark">Statut {!! $sort_icon('is_active') !!}</a>
                            </th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customerGroups as $group)
                            <tr>
                                <td>
                                    @can('view-customers')
                                        <a href="{{ route('customers.groups.show', $group) }}" class="fw-bold">{{ $group->name }}</a>
                                    @else
                                        <span class="fw-bold">{{ $group->name }}</span>
                                    @endcan
                                </td>
                                <td>{{ Str::limit($group->description, 80) }}</td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $group->customers_count }}</span>
                                </td>
                                <td class="text-center">
                                    @if ($group->is_active)
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-danger">Inactif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        @can('edit-customers')
                                            <a href="{{ route('customers.groups.edit', $group) }}" class="btn btn-outline-primary" title="Modifier"><i class="fas fa-edit"></i></a>
                                        @endcan
                                        @can('delete-customers')
                                            <form action="{{ route('customers.groups.destroy', $group) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce groupe ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Supprimer"><i class="fas fa-trash"></i></button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Aucun groupe de clients trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $customerGroups->links() }}
            </div>
        </div>
    </div>
</div>
@endsection