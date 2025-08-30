@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">Modifier le retour #{{ $return->id }} de l'ordre #{{ $order->id }}</h1>

    <form action="{{ route('returns.update', ['order' => $order->id, 'return' => $return->id]) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="product_id" class="block font-medium">Produit</label>
            <select name="product_id" id="product_id" class="border rounded w-full p-2">
                @foreach($order->products as $product)
                    <option value="{{ $product->id }}" {{ $return->product_id == $product->id ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
            @error('product_id')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="quantity" class="block font-medium">Quantité</label>
            <input type="number" name="quantity" id="quantity" value="{{ $return->quantity }}"
                   class="border rounded w-full p-2" min="1">
            @error('quantity')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="reason" class="block font-medium">Raison (facultatif)</label>
            <textarea name="reason" id="reason" class="border rounded w-full p-2">{{ $return->reason }}</textarea>
            @error('reason')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Mettre à jour</button>
        <a href="{{ route('returns.index', ['order' => $order->id]) }}" class="ml-2 text-gray-500">Annuler</a>
    </form>
</div>
@endsection
