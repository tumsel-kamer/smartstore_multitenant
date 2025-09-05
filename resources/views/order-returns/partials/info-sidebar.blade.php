{{-- resources/views/order-returns/partials/info-sidebar.blade.php --}}
<div class="card">
    <div class="card-header bg-primary text-white">
        <h6 class="mb-0">
            <i class="fas fa-info-circle me-2"></i>Return Information
        </h6>
    </div>
    <div class="card-body">
        <h6 class="text-primary">Return Process</h6>
        <ol class="list-unstyled">
            <li><i class="fas fa-check text-success me-2"></i>Select the order</li>
            <li><i class="fas fa-check text-success me-2"></i>Choose items to return</li>
            <li><i class="fas fa-check text-success me-2"></i>Specify quantities and reasons</li>
            <li><i class="fas fa-check text-success me-2"></i>Submit the return request</li>
        </ol>

        <hr>

        <h6 class="text-primary">Return Reasons</h6>
        <ul class="list-unstyled small">
            <li><strong>Defective:</strong> Item doesn't work properly</li>
            <li><strong>Wrong Item:</strong> Incorrect product was sent</li>
            <li><strong>Customer Changed Mind:</strong> Customer no longer wants the item</li>
            <li><strong>Damaged:</strong> Item was damaged during shipping</li>
            <li><strong>Other:</strong> Any other reason not listed above</li>
        </ul>

        <hr>

        <div class="alert alert-info small">
            <i class="fas fa-lightbulb me-2"></i>
            <strong>Tip:</strong> You can only return items that haven't been returned before. The system will automatically update inventory levels when returns are processed.
        </div>
    </div>
</div>