/**
 * This file is for the sales-returns-pending page.
 * It initializes the BulkActionsManager and AutoRefresh classes.
 */

// The classes are defined in the main sales-returns-pending.js file
// and are made available globally or through module export/import.
// For this setup, we assume they are globally accessible after the main script loads.

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new BulkActionsManager();
    new AutoRefresh(2); // Auto-refresh every 2 minutes

    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
