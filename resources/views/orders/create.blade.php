@extends('layouts.app')

@section('title', 'Nouvelle Commande')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus-circle"></i> Nouvelle Commande
            </h1>
            <small class="text-muted">Créer une nouvelle commande client</small>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour à la liste
        </a>
    </div>

    @include('partials.alerts')

    <form action="{{ route('orders.store') }}" method="POST" id="order-form">
        @csrf
        <x-orders.form :customers="$customers" />
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('product_search');
    const searchResultsContainer = document.getElementById('product-search-results');
    const itemsContainer = document.getElementById('order-items-container');
    const form = document.getElementById('order-form');

    let orderItems = [];
    let searchTimeout;

    // --- CONFIGURATION ---
    const TAX_RATE = {{ config('app.tax_rate', 19.25) / 100 }};
    const SHIPPING_COST = {{ config('app.shipping_cost', 2500) }};
    const FREE_SHIPPING_THRESHOLD = {{ config('app.free_shipping_threshold', 50000) }};
    const CURRENCY = 'FCFA';

    // --- EVENT LISTENERS ---
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const query = searchInput.value.trim();
            if (query.length >= 2) {
                searchProducts(query);
            } else {
                searchResultsContainer.innerHTML = '';
            }
        }, 300); // Debounce de 300ms
    });

    // Cacher les résultats si on clique ailleurs
    document.addEventListener('click', function(e) {
        if (!searchResultsContainer.contains(e.target) && e.target !== searchInput) {
            searchResultsContainer.innerHTML = '';
        }
    });

    // --- FUNCTIONS ---

    // Recherche de produits via AJAX
    async function searchProducts(query) {
        try {
            const response = await fetch(`{{ route('orders.searchProducts') }}?q=${query}`);
            if (!response.ok) throw new Error('Network response was not ok.');
            const products = await response.json();
            displaySearchResults(products);
        } catch (error) {
            console.error('Search error:', error);
            searchResultsContainer.innerHTML = '<div class="list-group-item text-danger">Erreur de recherche.</div>';
        }
    }

    // Affichage des résultats de recherche
    function displaySearchResults(products) {
        searchResultsContainer.innerHTML = '';
        if (products.length === 0) {
            searchResultsContainer.innerHTML = '<div class="list-group-item text-muted">Aucun produit trouvé.</div>';
            return;
        }

        products.forEach(product => {
            const item = document.createElement('a');
            item.href = '#';
            item.className = 'list-group-item list-group-item-action';
            item.innerHTML = `
                <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1">${product.name}</h6>
                    <small class="text-success">${formatCurrency(product.price)}</small>
                </div>
                <p class="mb-1 small text-muted">SKU: ${product.sku || 'N/A'} | Stock: ${product.quantity}</p>
            `;
            item.addEventListener('click', (e) => {
                e.preventDefault();
                addProductToOrder(product);
                searchInput.value = '';
                searchResultsContainer.innerHTML = '';
            });
            searchResultsContainer.appendChild(item);
        });
    }

    // Ajout d'un produit à la commande
    function addProductToOrder(product) {
        const existingItem = orderItems.find(item => item.product_id === product.id);

        if (existingItem) {
            existingItem.quantity++;
        } else {
            orderItems.push({
                product_id: product.id,
                name: product.name,
                price: product.price,
                quantity: 1,
            });
        }
        renderOrderItems();
    }

    // Affichage des articles dans le panier
    function renderOrderItems() {
        if (orderItems.length === 0) {
            itemsContainer.innerHTML = '<div class="alert alert-secondary text-center">Aucun produit ajouté à la commande.</div>';
            updateTotals();
            return;
        }

        let tableHtml = `
            <table class="table table-sm">
                <thead><tr><th>Produit</th><th>Prix</th><th class="text-center">Quantité</th><th class="text-end">Total</th><th></th></tr></thead>
                <tbody>`;

        orderItems.forEach((item, index) => {
            tableHtml += `
                <tr>
                    <td>${item.name}</td>
                    <td>${formatCurrency(item.price)}</td>
                    <td class="text-center" style="width: 120px;">
                        <input type="number" class="form-control form-control-sm text-center" value="${item.quantity}" min="1" onchange="updateQuantity(${index}, this.value)">
                    </td>
                    <td class="text-end">${formatCurrency(item.price * item.quantity)}</td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${index})">&times;</button></td>
                </tr>
            `;
        });

        tableHtml += '</tbody></table>';
        itemsContainer.innerHTML = tableHtml;
        updateTotals();
    }

    // Mise à jour des totaux
    function updateTotals() {
        const subtotal = orderItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = subtotal * TAX_RATE;
        const shipping = subtotal > 0 && subtotal < FREE_SHIPPING_THRESHOLD ? SHIPPING_COST : 0;
        const total = subtotal + tax + shipping;

        document.getElementById('order-subtotal').textContent = formatCurrency(subtotal);
        document.getElementById('order-tax').textContent = formatCurrency(tax);
        document.getElementById('order-shipping').textContent = formatCurrency(shipping);
        document.getElementById('order-total').textContent = formatCurrency(total);
    }

    // Fonctions globales pour les boutons inline
    window.updateQuantity = function(index, quantity) {
        const qty = parseInt(quantity);
        if (qty > 0) {
            orderItems[index].quantity = qty;
            renderOrderItems();
        }
    }

    window.removeItem = function(index) {
        orderItems.splice(index, 1);
        renderOrderItems();
    }

    // Préparation des données pour la soumission du formulaire
    form.addEventListener('submit', function(e) {
        // Supprimer les anciens champs cachés
        form.querySelectorAll('input[name^="order_items"]').forEach(el => el.remove());

        // Ajouter les nouveaux champs cachés
        orderItems.forEach((item, index) => {
            for (const key in item) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `order_items[${index}][${key}]`;
                input.value = item[key];
                form.appendChild(input);
            }
        });
    });

    // --- HELPERS ---
    function formatCurrency(amount) {
        return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: CURRENCY, minimumFractionDigits: 0 }).format(amount);
    }
});
</script>
@endpush
