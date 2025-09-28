// Import Bootstrap JavaScript
import 'bootstrap';
// resources/js/app.js
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
// Import Bootstrap CSS (si vous préférez l'importer ici plutôt que dans le CSS)
// import 'bootstrap/dist/css/bootstrap.min.css';

// Make sure Bootstrap is imported and available globally
import 'bootstrap';

// If you want Bootstrap available globally
window.bootstrap = require('bootstrap');

// Import des autres dépendances
import $ from 'jquery';
window.$ = window.jQuery = $;

// Configuration Axios si nécessaire
import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// CSRF Token pour Laravel
let token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

// Initialisation des tooltips Bootstrap (optionnel)
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser tous les tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialiser tous les popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
});