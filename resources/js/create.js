$(document).ready(function() {
    let saleItems = {}; // To store product data and avoid duplicates

    function updateNoItemsRow() {
        if ($('#sale-items-table tbody tr').length === 1 && $('#no-items-row').length) {
            $('#no-items-row').show();
        } else {
            $('#no-items-row').hide();
        }
    }

    // Product Search with debounce
    let searchTimeout;
    $('#product-search').on('keyup', function() {
        clearTimeout(searchTimeout);
        let query = $(this).val();
        
        if (query.length < 2) {
            $('#product-search-results').empty();
            return;
        }

        const searchUrl = $('#sale-form').data('search-url');

        searchTimeout = setTimeout(function() {
            $.ajax({
                url: searchUrl,
                type: 'GET',
                data: { 'query': query },
                success: function(data) {
                    let resultsHtml = '<ul class="list-group shadow-sm">';
                    if (data.length > 0) {
                        data.forEach(function(product) {
                            resultsHtml += `<li class="list-group-item list-group-item-action" data-product='${JSON.stringify(product)}'>
                                <strong>${product.name}</strong> (${product.sku}) - Stock: ${product.quantity}
                            </li>`;
                        });
                    } else {
                        resultsHtml += '<li class="list-group-item">Aucun produit trouvé</li>';
                    }
                    resultsHtml += '</ul>';
                    $('#product-search-results').html(resultsHtml);
                },
                error: function() {
                    $('#product-search-results').html('<ul class="list-group"><li class="list-group-item list-group-item-danger">Erreur lors de la recherche.</li></ul>');
                }
            });
        }, 300); // 300ms delay
    });

    // Add Product to table
    $(document).on('click', '#product-search-results li', function() {
        if (!$(this).data('product')) return;

        const product = $(this).data('product');

        if (saleItems[product.id]) {
            alert('Ce produit est déjà dans la liste.');
            // Highlight existing row
            $(`tr[data-product-id="${product.id}"]`).addClass('table-warning').delay(2000).queue(function() {
                $(this).removeClass('table-warning').dequeue();
            });
            return;
        }

        if (product.quantity <= 0) {
            alert('Ce produit est en rupture de stock.');
            return;
        }

        saleItems[product.id] = {
            ...product,
            sale_quantity: 1 // Default sale quantity
        };

        const priceFormatted = parseFloat(product.price).toFixed(2);
        const newRow = `
            <tr data-product-id="${product.id}">
                <td>${product.name}</td>
                <td>${product.sku}</td>
                <td class="unit-price">${priceFormatted} €</td>
                <td>
                    <input type="number" class="form-control form-control-sm sale-quantity" 
                           value="1" min="1" max="${product.quantity}" 
                           data-product-id="${product.id}" style="width: 80px;">
                </td>
                <td class="row-total">${priceFormatted} €</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-item-btn">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;

        $('#sale-items-table tbody').append(newRow);
        $('#product-search').val('');
        $('#product-search-results').empty();
        
        updateNoItemsRow();
        updateGrandTotal();
        updateHiddenInputs();
    });

    // Update quantity and totals
    $(document).on('change keyup', '.sale-quantity', function() {
        const productId = $(this).data('product-id');
        let quantity = parseInt($(this).val());
        const maxStock = parseInt($(this).attr('max'));

        if (isNaN(quantity) || quantity < 1) {
            quantity = 1;
            $(this).val(1);
        }
        if (quantity > maxStock) {
            alert(`Le stock maximum pour ce produit est de ${maxStock}.`);
            quantity = maxStock;
            $(this).val(maxStock);
        }

        const $row = $(this).closest('tr');
        const unitPrice = parseFloat($row.find('.unit-price').text());
        const rowTotal = quantity * unitPrice;

        $row.find('.row-total').text(rowTotal.toFixed(2) + ' €');
        saleItems[productId].sale_quantity = quantity;

        updateGrandTotal();
        updateHiddenInputs();
    });

    // Remove item from table
    $(document).on('click', '.remove-item-btn', function() {
        const $row = $(this).closest('tr');
        const productId = $row.data('product-id');

        delete saleItems[productId];
        $row.remove();

        updateNoItemsRow();
        updateGrandTotal();
        updateHiddenInputs();
    });

    // Update Grand Total
    function updateGrandTotal() {
        let grandTotal = 0;
        $('#sale-items-table tbody tr').each(function() {
            if ($(this).attr('id') !== 'no-items-row') {
                const rowTotalText = $(this).find('.row-total').text();
                grandTotal += parseFloat(rowTotalText);
            }
        });
        $('#grand-total').text(grandTotal.toFixed(2) + ' €');
    }

    // Update hidden inputs for form submission
    function updateHiddenInputs() {
        const $inputsContainer = $('#sale-items-inputs');
        $inputsContainer.empty();
        
        Object.values(saleItems).forEach((item, index) => {
            $inputsContainer.append(
                `<input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                 <input type="hidden" name="items[${index}][quantity]" value="${item.sale_quantity}">
                 <input type="hidden" name="items[${index}][price_at_sale]" value="${item.price}">`
            );
        });
    }

    // Form submission validation
    $('#sale-form').on('submit', function(e) {
        if (Object.keys(saleItems).length === 0) {
            e.preventDefault();
            alert('Veuillez ajouter au moins un produit à la vente.');
        }
    });

    // Hide search results when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#product-search').length && !$(e.target).closest('#product-search-results').length) {
            $('#product-search-results').empty();
        }
    });

    updateNoItemsRow(); // Initial check
});