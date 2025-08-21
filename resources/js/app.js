import './bootstrap';

// Import Bootstrap JavaScript
import 'bootstrap';

// Import des composants Bootstrap individuellement pour optimisation
import { Tooltip, Alert, Dropdown, Modal, Collapse } from 'bootstrap';

// Configuration globale
window.bootstrap = {
    Tooltip,
    Alert, 
    Dropdown,
    Modal,
    Collapse
};

// Initialisation automatique des tooltips
document.addEventListener('DOMContentLoaded', function() {
    // Tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new Tooltip(tooltipTriggerEl);
    });

    // Popovers 
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const alertInstance = Alert.getOrCreateInstance(alert);
            alertInstance.close();
        }, 5000);
    });
});

// Fonction utilitaire pour formater les devises
window.formatCurrency = function(amount, currency = 'EUR', locale = 'fr-FR') {
    return new Intl.NumberFormat(locale, {
        style: 'currency',
        currency: currency,
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount);
};

// Fonction utilitaire pour animer les nombres
window.animateValue = function(element, start, end, duration = 1000) {
    const startTime = performance.now();
    const range = end - start;
    
    function updateValue(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Easing function (ease-out)
        const easeOut = 1 - Math.pow(1 - progress, 3);
        const current = start + (range * easeOut);
        
        element.textContent = Math.round(current);
        
        if (progress < 1) {
            requestAnimationFrame(updateValue);
        }
    }
    
    requestAnimationFrame(updateValue);
};

// Debug function pour vérifier Bootstrap
window.checkBootstrap = function() {
    console.log('Bootstrap version:', typeof bootstrap !== 'undefined' ? 'Loaded' : 'Not loaded');
    console.log('Tooltip available:', typeof Tooltip !== 'undefined');
    console.log('Alert available:', typeof Alert !== 'undefined');
    console.log('Modal available:', typeof Modal !== 'undefined');
    
    // Test des classes CSS
    const testElement = document.createElement('div');
    testElement.className = 'btn btn-primary';
    document.body.appendChild(testElement);
    const styles = window.getComputedStyle(testElement);
    console.log('Bootstrap CSS loaded:', styles.backgroundColor !== 'rgba(0, 0, 0, 0)');
    document.body.removeChild(testElement);
};