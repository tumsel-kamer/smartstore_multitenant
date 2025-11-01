@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">Retours de la commande #{{ $order->id }}</h1>

    <a href="{{ route('orders.returns.create', ['order' => $order->id]) }}"
       class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Ajouter un retour</a>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full bg-white border">
        <thead>
            <tr class="bg-gray-100 border-b">
                <th class="px-4 py-2 text-left">Produit</th>
                <th class="px-4 py-2 text-left">Quantité</th>
                <th class="px-4 py-2 text-left">Raison</th>
                <th class="px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($returns as $return)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $return->product->name ?? 'Produit supprimé' }}</td>
                    <td class="px-4 py-2">{{ $return->quantity_returned }}</td>
                    <td class="px-4 py-2">{{ $return->reason }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('orders.returns.edit', ['order' => $order->id, 'return' => $return->id]) }}"
                           class="text-blue-500 mr-2">Éditer</a>
                        <form action="{{ route('orders.returns.destroy', ['order' => $order->id, 'return' => $return->id]) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500"
                                    onclick="return confirm('Voulez-vous vraiment supprimer ce retour ?')">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-2 text-center">Aucun retour enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection