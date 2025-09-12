/**
 * BaseManager - Classe de base pour la gestion des fonctionnalités communes
 */
class BaseManager {
    constructor() {
        this.isInitialized = false;
        this.config = {};
        this.debugMode = false;
    }

    /**
     * Initialise le gestionnaire
     */
    init(config = {}) {
        this.config = { ...this.config, ...config };
        this.isInitialized = true;
        this.setupEventListeners();
        console.log(`${this.constructor.name} initialized`);
    }

    /**
     * Configure les écouteurs d'événements de base
     */
    setupEventListeners() {
        // À implémenter dans les classes enfants
    }

    /**
     * Affiche un message de débogage si le mode debug est activé
     */
    debug(message, data = null) {
        if (this.debugMode) {
            console.log(`[${this.constructor.name}] ${message}`, data || '');
        }
    }

    /**
     * Affiche une notification à l'utilisateur
     */
    showNotification(message, type = 'info') {
        // Utilisation de Bootstrap toast si disponible
        if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
            const toastHtml = `
                <div class="toast align-items-center text-white bg-${this.getBootstrapColorClass(type)} border-0" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            `;
            
            const toastContainer = document.querySelector('.toast-container') || this.createToastContainer();
            toastContainer.insertAdjacentHTML('beforeend', toastHtml);
            
            const toastElement = toastContainer.lastElementChild;
            const toast = new bootstrap.Toast(toastElement);
            toast.show();
            
            // Supprimer l'élément après fermeture
            toastElement.addEventListener('hidden.bs.toast', () => {
                toastElement.remove();
            });
        } else {
            // Fallback avec alert simple
            alert(message);
        }
    }

    /**
     * Crée un conteneur pour les toasts s'il n'existe pas
     */
    createToastContainer() {
        const container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        document.body.appendChild(container);
        return container;
    }

    /**
     * Convertit le type de notification en classe Bootstrap
     */
    getBootstrapColorClass(type) {
        const colorMap = {
            'success': 'success',
            'error': 'danger',
            'warning': 'warning',
            'info': 'info'
        };
        return colorMap[type] || 'info';
    }

    /**
     * Effectue une requête AJAX avec gestion d'erreur
     */
    async makeRequest(url, options = {}) {
        const defaultOptions = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }
        };

        const finalOptions = { ...defaultOptions, ...options };

        try {
            const response = await fetch(url, finalOptions);
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            this.debug('Request failed', error);
            throw error;
        }
    }

    /**
     * Formate un nombre en monnaie
     */
    formatCurrency(amount, currency = 'FCFA') {
        const formatter = new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        
        return `${formatter.format(amount)} ${currency}`;
    }

    /**
     * Valide un formulaire
     */
    validateForm(formElement) {
        if (!formElement) return false;

        const requiredFields = formElement.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                this.showFieldError(field, 'Ce champ est requis');
                isValid = false;
            } else {
                this.clearFieldError(field);
            }
        });

        return isValid;
    }

    /**
     * Affiche une erreur sur un champ
     */
    showFieldError(field, message) {
        field.classList.add('is-invalid');
        
        let feedback = field.parentElement.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            field.parentElement.appendChild(feedback);
        }
        feedback.textContent = message;
    }

    /**
     * Efface l'erreur d'un champ
     */
    clearFieldError(field) {
        field.classList.remove('is-invalid');
        const feedback = field.parentElement.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.remove();
        }
    }

    /**
     * Sauvegarde des données en localStorage
     */
    saveToStorage(key, data) {
        try {
            localStorage.setItem(key, JSON.stringify(data));
            return true;
        } catch (error) {
            this.debug('Storage save failed', error);
            return false;
        }
    }

    /**
     * Récupération des données du localStorage
     */
    loadFromStorage(key) {
        try {
            const data = localStorage.getItem(key);
            return data ? JSON.parse(data) : null;
        } catch (error) {
            this.debug('Storage load failed', error);
            return null;
        }
    }

    /**
     * Suppression des données du localStorage
     */
    removeFromStorage(key) {
        try {
            localStorage.removeItem(key);
            return true;
        } catch (error) {
            this.debug('Storage remove failed', error);
            return false;
        }
    }
}

// Export pour utilisation modulaire si nécessaire
if (typeof module !== 'undefined' && module.exports) {
    module.exports = BaseManager;
}
else {
    window.BaseManager = BaseManager;
}