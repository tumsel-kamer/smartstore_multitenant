export function setupDeleteConfirmation(selector) {
    $(document).on('click', selector, function(e) {
        if (!confirm($(this).data('confirm'))) {
            e.preventDefault();
        }
    });
}

export function setupReturnProcessing(selector) {
    $(document).on('click', selector, function() {
        if (confirm('Voulez-vous traiter un retour pour cette vente?')) {
            window.location.href = `/sales/returns/create?sale_id=${$(this).data('sale-id')}`;
        }
    });
}

export function setupReturnDetails(selector) {
    $(document).on('click', selector, function() {
        const returnId = $(this).data('return-id');
        if (returnId) {
            window.location.href = `/sales/returns/${returnId}`;
        }
    });
}

export function initializeReturnsDataTable(selector) {
    $(selector).DataTable({
        language: {
            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json"
        },
        order: [[2, "desc"]],
        pageLength: 25,
        responsive: true
    });
}