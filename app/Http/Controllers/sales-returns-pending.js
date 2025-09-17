class BulkActionsManager {
    constructor() {
        this.selectAll = document.getElementById('select-all');
        this.checkboxes = document.querySelectorAll('.return-checkbox');
        this.selectedCount = document.getElementById('selected-count');
        this.bulkSubmit = document.getElementById('bulk-submit');
        this.selectedReturnsInput = document.getElementById('selected-returns-input');
        this.bulkAction = document.getElementById('bulk-action');
        this.bulkForm = document.getElementById('bulk-action-form');

        this.initEventListeners();
    }

    initEventListeners() {
        // Select all checkbox
        this.selectAll?.addEventListener('change', (e) => {
            this.checkboxes.forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
            this.updateSelection();
        });

        // Individual checkboxes
        this.checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => this.updateSelection());
        });

        // Action dropdown
        this.bulkAction?.addEventListener('change', () => this.updateSelection());

        // Form submission
        this.bulkForm?.addEventListener('submit', (e) => this.handleFormSubmit(e));
    }

    updateSelection() {
        const selected = Array.from(this.checkboxes).filter(cb => cb.checked);
        const selectedIds = selected.map(cb => cb.value);
        
        // Update counter
        if (this.selectedCount) {
            this.selectedCount.textContent = selected.length;
        }
        
        // Update hidden input
        if (this.selectedReturnsInput) {
            this.selectedReturnsInput.value = selectedIds.join(',');
        }
        
        // Enable/disable submit button
        if (this.bulkSubmit) {
            this.bulkSubmit.disabled = selected.length === 0 || !this.bulkAction?.value;
        }
        
        // Update select all checkbox
        if (this.selectAll) {
            this.selectAll.indeterminate = selected.length > 0 && selected.length < this.checkboxes.length;
            this.selectAll.checked = selected.length === this.checkboxes.length && this.checkboxes.length > 0;
        }
    }

    handleFormSubmit(e) {
        const action = this.bulkAction?.value;
        const count = this.selectedCount?.textContent || '0';
        
        if (!action) {
            e.preventDefault();
            alert('Please select an action.');
            return;
        }
        
        const messages = {
            approve: `Are you sure you want to approve ${count} return(s)? Stock will be updated.`,
            reject: `Are you sure you want to reject ${count} return(s)?`,
            export: null // No confirmation needed for export
        };
        
        const message = messages[action];
        if (message && !confirm(message)) {
            e.preventDefault();
        }
    }
}

// Auto-refresh functionality
class AutoRefresh {
    constructor(intervalMinutes = 2) {
        this.intervalMinutes = intervalMinutes;
        this.intervalId = null;
        this.init();
    }

    init() {
        // Only auto-refresh if page is visible and has pending returns
        if (document.querySelectorAll('.return-checkbox').length > 0) {
            this.start();
        }

        // Pause/resume based on page visibility
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                this.start();
            } else {
                this.stop();
            }
        });
    }

    start() {
        this.stop(); // Clear any existing interval
        this.intervalId = setTimeout(() => {
            if (document.visibilityState === 'visible') {
                window.location.reload();
            }
        }, this.intervalMinutes * 60 * 1000);
    }

    stop() {
        if (this.intervalId) {
            clearTimeout(this.intervalId);
            this.intervalId = null;
        }
    }
}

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