@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6 px-4">
    {{-- En-tête --}}
    <div class="mb-6">
        <div class="flex items-center mb-2">
            <a href="{{ route('orders-returns.index') }}" class="text-gray-600 hover:text-gray-900 mr-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Créer un Retour de Commande</h1>
        </div>
        <p class="text-gray-600">Enregistrez un retour de produit pour une commande existante</p>
    </div>

    {{-- Messages d'erreur --}}
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire --}}
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form action="{{ route('orders-returns.store') }}" method="POST" id="returnForm">
            @csrf

            {{-- Sélection de la commande --}}
            <div class="mb-6">
                <label for="order_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Commande <span class="text-red-500">*</span>
                </label>
                <select name="order_id" 
                        id="order_id" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required>
                    <option value="">-- Sélectionnez une commande --</option>
                    @if(isset($order))
                        <option value="{{ $order->id }}" selected>
                            Commande #{{ $order->id }} - {{ $order->customer->name ?? 'N/A' }}
                        </option>
                    @endif
                </select>
                <p class="text-sm text-gray-500 mt-1">Sélectionnez la commande pour laquelle créer un retour</p>
            </div>

            {{-- Détails de la commande (chargé dynamiquement) --}}
            <div id="orderDetails" class="hidden mb-6">
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <h3 class="text-lg font-semibold mb-2">Détails de la commande</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <span class="text-sm text-gray-600">Client:</span>
                            <p class="font-medium" id="customerName">-</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-600">Date:</span>
                            <p class="font-medium" id="orderDate">-</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-600">Total:</span>
                            <p class="font-medium" id="orderTotal">-</p>
                        </div>
                    </div>
                </div>

                {{-- Produits de la commande --}}
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-3">Produits à retourner</h3>
                    <div id="productsContainer" class="space-y-3">
                        <!-- Les produits seront ajoutés ici dynamiquement -->
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            <div class="mb-6">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                    Notes / Commentaires
                </label>
                <textarea name="notes" 
                          id="notes" 
                          rows="4"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Ajoutez des notes supplémentaires sur ce retour...">{{ old('notes') }}</textarea>
            </div>

            {{-- Boutons --}}
            <div class="flex justify-end space-x-3">
                <a href="{{ route('orders-returns.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" 
                        id="submitBtn"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                    Créer le retour
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const orderSelect = document.getElementById('order_id');
    const orderDetails = document.getElementById('orderDetails');
    const productsContainer = document.getElementById('productsContainer');
    const submitBtn = document.getElementById('submitBtn');
    const customerName = document.getElementById('customerName');
    const orderDate = document.getElementById('orderDate');
    const orderTotal = document.getElementById('orderTotal');

    // =========================================
    // CONFIGURATION HYBRIDE (Web + Electron)
    // =========================================
    const isElectron = navigator.userAgent.toLowerCase().indexOf('electron') > -1;
    const baseUrl = isElectron ? 'http://localhost:8000/api/v1/electron' : '/api/v1';
    
    // Pour debug : afficher le contexte
    console.log('Application context:', isElectron ? 'Electron' : 'Web Browser');
    console.log('Base URL:', baseUrl);

    /**
     * Fonction pour obtenir les headers selon le contexte
     */
    function getHeaders() {
        const headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };

        if (isElectron) {
            // Pour Electron : utiliser le token API (Bearer)
            const apiToken = localStorage.getItem('api_token') || sessionStorage.getItem('api_token');
            if (apiToken) {
                headers['Authorization'] = `Bearer ${apiToken}`;
            } else {
                console.warn('⚠️ No API token found for Electron. Please authenticate first.');
            }
        } else {
            // Pour Web : utiliser le token CSRF
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken.content;
            } else {
                console.warn('⚠️ No CSRF token found. Make sure meta tag exists in layout.');
            }
        }

        return headers;
    }

    /**
     * Fonction pour construire l'URL complète
     */
    function buildUrl(path) {
        return `${baseUrl}${path}`;
    }

    // Si une commande est pré-sélectionnée
    @if(isset($order))
        loadOrderProducts(@json($order));
    @endif

    orderSelect.addEventListener('change', function() {
        const orderId = this.value;
        
        if (!orderId) {
            orderDetails.classList.add('hidden');
            submitBtn.disabled = true;
            return;
        }

        loadOrderDetails(orderId);
    });

    /**
     * Charge les détails d'une commande via API
     */
    function loadOrderDetails(orderId) {
        // Afficher un loader
        productsContainer.innerHTML = `
            <div class="text-center py-4">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                <p class="text-gray-600 mt-2">Chargement des détails...</p>
            </div>
        `;
        orderDetails.classList.remove('hidden');

        // Construire l'URL selon le contexte
        const url = buildUrl(`/orders/${orderId}`);
        
        console.log('Fetching order details from:', url);

        // Appel API hybride
        fetch(url, {
            method: 'GET',
            headers: getHeaders(),
            credentials: isElectron ? 'omit' : 'same-origin' // Important pour les cookies en web
        })
        .then(response => {
            console.log('Response status:', response.status);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Order data received:', data);
            
            if (data.success) {
                loadOrderProducts(data.data);
            } else {
                throw new Error(data.message || 'Erreur inconnue');
            }
        })
        .catch(error => {
            console.error('Error loading order:', error);
            
            productsContainer.innerHTML = `
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                    <p class="font-medium">❌ Erreur de chargement</p>
                    <p class="text-sm mt-1">${error.message}</p>
                    <p class="text-xs mt-2 text-gray-600">
                        Contexte: ${isElectron ? 'Electron' : 'Web'} | URL: ${url}
                    </p>
                </div>
            `;
            submitBtn.disabled = true;
        });
    }

    /**
     * Affiche les produits de la commande
     */
    function loadOrderProducts(order) {
        console.log('Loading products for order:', order);

        // Afficher les informations de la commande
        customerName.textContent = order.customer?.name || 'N/A';
        orderDate.textContent = new Date(order.created_at).toLocaleDateString('fr-FR');
        orderTotal.textContent = new Intl.NumberFormat('fr-FR').format(order.total_price || 0) + ' FCFA';

        // Afficher les produits
        productsContainer.innerHTML = '';
        
        if (!order.items || order.items.length === 0) {
            productsContainer.innerHTML = `
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg">
                    ⚠️ Aucun produit disponible dans cette commande.
                </div>
            `;
            submitBtn.disabled = true;
            return;
        }

        order.items.forEach((item, index) => {
            const productHtml = `
                <div class="border border-gray-200 rounded-lg p-4 product-item">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-3">
                            <input type="checkbox" 
                                   name="items[${index}][selected]" 
                                   id="product_${item.product_id}"
                                   class="product-checkbox w-5 h-5 text-blue-600 rounded focus:ring-2 focus:ring-blue-500"
                                   data-product-id="${item.product_id}">
                            <label for="product_${item.product_id}" class="font-medium text-gray-900 cursor-pointer">
                                ${item.product.name}
                            </label>
                        </div>
                        <span class="text-sm text-gray-600">Commandé: ${item.quantity}</span>
                    </div>
                    
                    <div class="product-fields hidden pl-8 space-y-3">
                        <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Quantité à retourner <span class="text-red-500">*</span>
                                </label>
                                <input type="number" 
                                       name="items[${index}][quantity_returned]" 
                                       min="1" 
                                       max="${item.quantity}"
                                       class="quantity-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="Quantité">
                                <p class="text-xs text-gray-500 mt-1">Maximum: ${item.quantity}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Raison <span class="text-red-500">*</span>
                                </label>
                                <select name="items[${index}][reason]" 
                                        class="reason-select w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">-- Sélectionnez --</option>
                                    <option value="defective">Défectueux</option>
                                    <option value="wrong_item">Mauvais article</option>
                                    <option value="damaged">Endommagé</option>
                                    <option value="customer_change_mind">Changement d'avis</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            productsContainer.insertAdjacentHTML('beforeend', productHtml);
        });

        // Gérer les événements des checkboxes
        document.querySelectorAll('.product-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const productItem = this.closest('.product-item');
                const fields = productItem.querySelector('.product-fields');
                const quantityInput = fields.querySelector('.quantity-input');
                const reasonSelect = fields.querySelector('.reason-select');
                
                if (this.checked) {
                    fields.classList.remove('hidden');
                    quantityInput.required = true;
                    reasonSelect.required = true;
                } else {
                    fields.classList.add('hidden');
                    quantityInput.required = false;
                    reasonSelect.required = false;
                    quantityInput.value = '';
                    reasonSelect.value = '';
                }
                
                updateSubmitButton();
            });
        });

        orderDetails.classList.remove('hidden');
        updateSubmitButton();
    }

    /**
     * Met à jour l'état du bouton de soumission
     */
    function updateSubmitButton() {
        const anyChecked = document.querySelectorAll('.product-checkbox:checked').length > 0;
        submitBtn.disabled = !anyChecked;
    }

    // =========================================
    // GESTION DE LA SOUMISSION DU FORMULAIRE
    // =========================================
    document.getElementById('returnForm').addEventListener('submit', function(e) {
        // Validation supplémentaire
        const checkedProducts = document.querySelectorAll('.product-checkbox:checked');
        
        if (checkedProducts.length === 0) {
            e.preventDefault();
            alert('Veuillez sélectionner au moins un produit à retourner.');
            return false;
        }

        // Vérifier que chaque produit coché a une quantité et une raison
        let isValid = true;
        checkedProducts.forEach(checkbox => {
            const productItem = checkbox.closest('.product-item');
            const quantityInput = productItem.querySelector('.quantity-input');
            const reasonSelect = productItem.querySelector('.reason-select');
            
            if (!quantityInput.value || !reasonSelect.value) {
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Veuillez remplir la quantité et la raison pour tous les produits sélectionnés.');
            return false;
        }

        // Afficher un indicateur de chargement
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Création en cours...
        `;

        console.log('Form submitted in context:', isElectron ? 'Electron' : 'Web');
    });
});
</script>
@endpush
@endsection