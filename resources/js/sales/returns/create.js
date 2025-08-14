$(document).ready(function() {
    const saleIdInput = $('#sale_id');
    const loadDetailsBtn = $('#load-sale-details');
    const detailsContainer = $('#sale-details-container');
    const saleInfoDiv = $('#sale-info');
    const productSelect = $('#product_id');
    const quantityInput = $('#quantity_returned');
    const quantityHelp = $('#quantity-help');
    const refundInput = $('#refund_amount');
    const reasonTextarea = $('#reason');
    const submitBtn = $('#submit-return-btn');
    const form = $('#return-form');
    const getSaleDetailsUrlTemplate = form.data('get-sale-details-url');

    let saleItems = []; // To store items from the loaded sale

    // Function to fetch and display sale details
    function loadSaleDetails(saleId) {
        if (!saleId) {
            alert('Veuillez entrer un ID de vente.');
            return;
        }

        const url = getSaleDetailsUrlTemplate.replace('SALE_ID_PLACEHOLDER', saleId);

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                saleItems = response.items;
                const saleDate = new Date(response.sale.created_at).toLocaleDateString('fr-FR');
                saleInfoDiv.html(`<strong>Vente #${response.sale.id}</strong> du ${saleDate} - Total: ${response.sale.total_amount} FCFA`);

                productSelect.empty().append('<option value="">Sélectionnez un produit</option>');
                if (saleItems.length > 0) {
                    saleItems.forEach(item => {
                        productSelect.append(
                            `<option value="${item.product_id}" data-quantity-sold="${item.quantity_sold}" data-unit-price="${item.unit_price}">
                                ${item.product_name} (Vendu: ${item.quantity_sold})
                            </option>`
                        );
                    });
                    productSelect.prop('disabled', false);
                } else {
                    productSelect.append('<option value="">Aucun article trouvé pour cette vente</option>');
                    productSelect.prop('disabled', true);
                }

                detailsContainer.removeClass('d-none');
                resetReturnFields();
            },
            error: function(xhr) {
                detailsContainer.addClass('d-none');
                resetReturnFields();
                const errorMsg = xhr.status === 404 ? 'Vente non trouvée.' : 'Erreur lors du chargement des détails.';
                alert(errorMsg);
            }
        });
    }

    function resetReturnFields() {
        quantityInput.prop('disabled', true).val('');
        refundInput.prop('disabled', true).val('');
        reasonTextarea.prop('disabled', true).val('');
        submitBtn.prop('disabled', true);
        quantityHelp.text('');
    }

    loadDetailsBtn.on('click', function() {
        loadSaleDetails(saleIdInput.val());
    });

    productSelect.on('change', function() {
        const selectedOption = $(this).find('option:selected');
        if ($(this).val()) {
            const quantitySold = selectedOption.data('quantity-sold');
            quantityInput.prop('disabled', false).attr('max', quantitySold).val(1);
            quantityHelp.text(`Max: ${quantitySold}`);
            refundInput.prop('disabled', false);
            reasonTextarea.prop('disabled', false);
            submitBtn.prop('disabled', false);
            calculateRefund();
        } else {
            resetReturnFields();
        }
    });

    quantityInput.on('input', calculateRefund);

    function calculateRefund() {
        const selectedOption = productSelect.find('option:selected');
        const unitPrice = selectedOption.data('unit-price');
        const quantity = parseInt(quantityInput.val(), 10) || 0;
        const maxQuantity = parseInt(quantityInput.attr('max'), 10);

        if (quantity > maxQuantity) {
            quantityInput.val(maxQuantity);
            refundInput.val((unitPrice * maxQuantity).toFixed(2));
        } else {
            refundInput.val((unitPrice * quantity).toFixed(2));
        }
    }

    if (saleIdInput.val()) {
        loadSaleDetails(saleIdInput.val());
    }
});