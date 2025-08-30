@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">Tous les retours en attente</h1>

    @if($pendingReturns->isEmpty())
        <div class="text-gray-500">Aucun retour en attente.</div>
    @else
        <table class="min-w-full bg-white border">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="px-4 py-2 text-left">Commande #</th>
                    <th class="px-4 py-2 text-left">Produit</th>
                    <th class="px-4 py-2 text-left">Quantité</th>
                    <th class="px-4 py-2 text-left">Raison</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingReturns as $return)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $return->order->id ?? 'Commande supprimée' }}</td>
                        <td class="px-4 py-2">{{ $return->product->name ?? 'Produit supprimé' }}</td>
                        <td class="px-4 py-2">{{ $return->quantity }}</td>
                        <td class="px-4 py-2">{{ $return->reason }}</td>
                        <td class="px-4 py-2">
                            <a href="{{ route('returns.edit', ['order' => $return->order->id, 'return' => $return->id]) }}"
                               class="text-blue-500 mr-2">Éditer</a>
                            <form action="{{ route('returns.destroy', ['order' => $return->order->id, 'return' => $return->id]) }}"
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
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
