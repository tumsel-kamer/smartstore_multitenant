<style>
    /*
     * Fix for buttons inside forms within a Bootstrap 5 btn-group.
     * The `display: contents` property makes the form's children (the buttons)
     * behave as direct children of the btn-group, allowing Bootstrap's
     * grouped button styles (e.g., border-radius) to apply correctly.
     */
    .btn-group > form {
        display: contents;
    }

    /*
     * Custom styling for the indeterminate state of the "select all" checkbox.
     * This provides a clear visual cue when some, but not all, items are selected.
     */
    #select-all:indeterminate {
        background-color: #0d6efd; /* Bootstrap primary color */
        border-color: #0d6efd;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M6 10h8'/%3e%3c/svg%3e");
    }

    /*
     * Add a subtle pulse animation to the bulk action button when it's enabled.
     * This draws the user's attention to the now-available action.
     */
    #bulk-submit:not(:disabled) {
        animation: pulse-warning 1.75s infinite;
    }

    @keyframes pulse-warning {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(255, 193, 7, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
        }
    }
</style>