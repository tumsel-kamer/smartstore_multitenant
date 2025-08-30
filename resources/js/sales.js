
// resources/js/sales.js
document.addEventListener('DOMContentLoaded', () => {
    const addItemBtn = document.getElementById('add-item');
    const saleItems = document.getElementById('sale-items');
    const totalInput = document.getElementById('total');

    /** ----------------------
     * Gestion des lignes dynamiques
     * ---------------------- */
    if (addItemBtn && saleItems) {
        addItemBtn.addEventListener('click', () => {
            const newItem = document.createElement('div');
            newItem.classList.add('sale-item', 'flex', 'space-x-2', 'mb-2');

            newItem.innerHTML = `
                <div class="relative flex-1">
                    <input type="text" name="products[]" placeholder="Produit" class="form-input w-full product-input" autocomplete="off" />
                    <div class="autocomplete-results hidden absolute z-10 bg-white border border-gray-200 w-full rounded shadow"></div>
                </div>
                <input type="number" name="quantities[]" placeholder="Qté" class="form-input w-24" value="1" />
                <input type="number" name="prices[]" placeholder="Prix" class="form-input w-24" value="0" />
                <button type="button" class="btn btn-danger remove-item">X</button>
            `;

            saleItems.appendChild(newItem);
        });

        // Supprimer un item
        saleItems.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-item')) {
                e.target.closest('.sale-item').remove();
                updateTotal();
            }
        });
    }

    /** ----------------------
     * Autocomplétion produits
     * ---------------------- */
    function attachAutocomplete(input) {
        const resultsBox = input.nextElementSibling; // .autocomplete-results

        input.addEventListener('input', async () => {
            const query = input.value.trim();
            if (query.length < 2) {
                resultsBox.innerHTML = '';
                resultsBox.classList.add('hidden');
                return;
            }

            try {
                const response = await fetch(`/products/search?q=${encodeURIComponent(query)}`);
                const products = await response.json();

                if (products.length > 0) {
                    resultsBox.innerHTML = products.map(p =>
                        `<div class="p-2 cursor-pointer hover:bg-gray-100" data-id="${p.id}" data-price="${p.price}">
                            ${p.name} - ${p.price} FCFA
                        </div>`
                    ).join('');
                    resultsBox.classList.remove('hidden');
                } else {
                    resultsBox.innerHTML = '<div class="p-2 text-gray-500">Aucun résultat</div>';
                    resultsBox.classList.remove('hidden');
                }
            } catch (err) {
                console.error('Erreur autocomplétion:', err);
            }
        });

        resultsBox.addEventListener('click', (e) => {
            if (e.target.dataset.id) {
                input.value = e.target.textContent.split(' - ')[0]; // Nom produit
                const priceInput = input.closest('.sale-item').querySelector('input[name="prices[]"]');
                if (priceInput) priceInput.value = e.target.dataset.price;
                resultsBox.innerHTML = '';
                resultsBox.classList.add('hidden');
                updateTotal();
            }
        });
    }

    // Attacher sur inputs existants
    document.querySelectorAll('.product-input').forEach(input => attachAutocomplete(input));

    // Attacher sur les nouveaux inputs ajoutés
    if (saleItems) {
        saleItems.addEventListener('focusin', (e) => {
            if (e.target.classList.contains('product-input') && !e.target.dataset.autocomplete) {
                attachAutocomplete(e.target);
                e.target.dataset.autocomplete = "true";
            }
        });
    }

    /** ----------------------
     * Recalcul du total
     * ---------------------- */
    function updateTotal() {
        let total = 0;
        saleItems.querySelectorAll('.sale-item').forEach(item => {
            const qty = parseFloat(item.querySelector('input[name="quantities[]"]').value) || 0;
            const price = parseFloat(item.querySelector('input[name="prices[]"]').value) || 0;
            total += qty * price;
        });
        if (totalInput) totalInput.value = total.toFixed(2);
    }

    if (saleItems) {
        saleItems.addEventListener('input', updateTotal);
    }
});
