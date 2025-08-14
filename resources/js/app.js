// Import Bootstrap or other base libraries if you manage them locally
import './bootstrap';

import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// Bootstrap JavaScript
import * as bootstrap from 'bootstrap';

// Import Chart.js and make it available globally
import Chart from 'chart.js/auto';
window.Chart = Chart;

// jQuery si nécessaire
import $ from 'jquery';
window.$ = window.jQuery = $;

// Bootstrap CSS
import 'bootstrap/dist/css/bootstrap.min.css';

// Rendre Bootstrap disponible globalement
window.bootstrap = bootstrap;

console.log('SmartStore assets loaded successfully');

// Fonctions utilitaires globales
window.SmartStore = {
    // Fonction pour afficher les notifications
    showNotification: function(message, type = 'success') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    },

    // Fonction pour confirmer les actions
    confirmAction: function(message, callback) {
        if (confirm(message)) {
            callback();
        }
    },

    // Fonction pour formatter les nombres
    formatNumber: function(number) {
        return new Intl.NumberFormat('fr-FR').format(number);
    },

    // Fonction pour formatter la devise
    formatCurrency: function(amount) {
        return new Intl.NumberFormat('fr-FR', {
            style: 'currency',
            currency: 'XAF',
            minimumFractionDigits: 0
        }).format(amount);
    }
};