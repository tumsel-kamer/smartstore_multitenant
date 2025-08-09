/**
 * =========================================
 * CATEGORIES INDEX - JAVASCRIPT
 * =========================================
 */

class CategoriesManager {
    constructor() {
        this.init();
    }

    /**
     * Initialise tous les événements et fonctionnalités
     */
    init() {
        this.initTooltips();
        this.initAlerts();
        this.initDeleteConfirmation();
        this.initTableInteractions();
        this.initResponsiveFeatures();
    }

    /**
     * Initialise les tooltips Bootstrap
     */
    initTooltips() {
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => 
            new bootstrap.Tooltip(tooltipTriggerEl, {
                delay: { show: 500, hide: 100 }
            })
        );
    }

    /**
     * Gestion automatique des alertes
     */
    initAlerts() {
        const alerts = document.querySelectorAll('.alert[data-auto-dismiss="true"]');
        
        alerts.forEach(alert => {
            // Auto-hide après 5 secondes
            setTimeout(() => {
                this.dismissAlert(alert);
            }, 5000);

            // Animation d'entrée
            alert.style.animation = 'slideIn 0.3s ease-out';
        });
    }

    /**
     * Masque une alerte avec animation
     */
    dismissAlert(alert) {
        if (alert && !alert.classList.contains('fade')) return;
        
        alert.style.animation = 'fadeOut 0.3s ease-out forwards';
        
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) {
                bsAlert.close();
            }
        }, 300);
    }

    /**
     * Gestion de la confirmation de suppression
     */
    initDeleteConfirmation() {
        const deleteForms = document.querySelectorAll('.delete-form');
        
        deleteForms.forEach(form => {
            form.addEventListener('submit', (e) => {
                const button = form.querySelector('.delete-btn');
                const categoryName = button.dataset.categoryName;
                
                const confirmed = this.showDeleteConfirmation(categoryName);
                
                if (!confirmed) {
                    e.preventDefault();
                    return false;
                }

                // Animation de chargement
                this.showLoadingState(button);
            });
        });
    }

    /**
     * Affiche la boîte de dialogue de confirmation personnalisée
     */
    showDeleteConfirmation(categoryName) {
        const message = `Êtes-vous sûr de vouloir supprimer la catégorie "${categoryName}" ?\n\nCette action est irréversible.`;
        return confirm(message);
    }

    /**
     * Affiche l'état de chargement sur un bouton
     */
    showLoadingState(button) {
        const originalContent = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
        
        // Restaurer après 5 secondes (au cas où)
        setTimeout(() => {
            button.innerHTML = originalContent;
            button.disabled = false;
        }, 5000);
    }

    /**
     * Interactions avec le tableau
     */
    initTableInteractions() {
        const tableRows = document.querySelectorAll('.categories-table tbody tr');
        
        tableRows.forEach(row => {
            // Double-clic pour voir les détails
            row.addEventListener('dblclick', (e) => {
                const viewLink = row.querySelector('.btn-info');
                if (viewLink && !e.target.closest('.action-buttons')) {
                    window.location.href = viewLink.href;
                }
            });

            // Effet de survol amélioré
            row.addEventListener('mouseenter', () => {
                this.highlightRow(row, true);
            });

            row.addEventListener('mouseleave', () => {
                this.highlightRow(row, false);
            });
        });
    }

    /**
     * Met en évidence une ligne du tableau
     */
    highlightRow(row, highlight) {
        const actionButtons = row.querySelector('.action-buttons');
        
        if (highlight) {
            row.style.boxShadow = '0 4px 12px rgba(0, 123, 255, 0.15)';
            if (actionButtons) {
                actionButtons.style.transform = 'scale(1.05)';
            }
        } else {
            row.style.boxShadow = '';
            if (actionButtons) {
                actionButtons.style.transform = '';
            }
        }
    }

    /**
     * Fonctionnalités responsives
     */
    initResponsiveFeatures() {
        // Détection de la taille d'écran
        this.handleResponsive();
        window.addEventListener('resize', () => this.handleResponsive());

        // Navigation clavier
        this.initKeyboardNavigation();
    }

    /**
     * Gère l'affichage responsive
     */
    handleResponsive() {
        const isMobile = window.innerWidth < 768;
        const actionButtons = document.querySelectorAll('.action-buttons');

        actionButtons.forEach(buttonGroup => {
            if (isMobile) {
                buttonGroup.classList.add('mobile-actions');
                this.addMobileLabels(buttonGroup);
            } else {
                buttonGroup.classList.remove('mobile-actions');
                this.removeMobileLabels(buttonGroup);
            }
        });
    }

    /**
     * Ajoute des labels pour mobile
     */
    addMobileLabels(buttonGroup) {
        const buttons = buttonGroup.querySelectorAll('.btn');
        buttons.forEach(btn => {
            if (!btn.querySelector('.btn-label')) {
                const icon = btn.querySelector('i');
                let label = '';
                
                if (btn.classList.contains('btn-info')) label = ' Voir';
                else if (btn.classList.contains('btn-warning')) label = ' Modifier';
                else if (btn.classList.contains('btn-danger')) label = ' Supprimer';
                
                if (label) {
                    const labelSpan = document.createElement('span');
                    labelSpan.className = 'btn-label';
                    labelSpan.textContent = label;
                    btn.appendChild(labelSpan);
                }
            }
        });
    }

    /**
     * Supprime les labels mobile
     */
    removeMobileLabels(buttonGroup) {
        const labels = buttonGroup.querySelectorAll('.btn-label');
        labels.forEach(label => label.remove());
    }

    /**
     * Navigation au clavier
     */
    initKeyboardNavigation() {
        document.addEventListener('keydown', (e) => {
            // Échap pour fermer les alertes
            if (e.key === 'Escape') {
                const alerts = document.querySelectorAll('.alert.show');
                alerts.forEach(alert => this.dismissAlert(alert));
            }

            // Ctrl+N pour nouvelle catégorie
            if (e.ctrlKey && e.key === 'n') {
                e.preventDefault();
                const createLink = document.querySelector('a[href*="create"]');
                if (createLink) {
                    window.location.href = createLink.href;
                }
            }
        });
    }

    /**
     * Méthodes utilitaires
     */
    
    /**
     * Affiche un message de succès
     */
    showSuccessMessage(message) {
        this.showAlert(message, 'success');
    }

    /**
     * Affiche un message d'erreur
     */
    showErrorMessage(message) {
        this.showAlert(message, 'danger');
    }

    /**
     * Affiche une alerte personnalisée
     */
    showAlert(message, type = 'info') {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert" data-auto-dismiss="true">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;

        const container = document.querySelector('.container');
        const existingAlerts = container.querySelector('.alert');
        
        if (existingAlerts) {
            existingAlerts.insertAdjacentHTML('afterend', alertHtml);
        } else {
            const firstChild = container.firstElementChild;
            firstChild.insertAdjacentHTML('afterend', alertHtml);
        }

        // Réinitialiser les alertes pour cette nouvelle alerte
        this.initAlerts();
    }

    /**
     * Actualise le compteur de produits pour une catégorie
     */
    updateProductCount(categoryId, newCount) {
        const row = document.querySelector(`tr td:first-child[textContent="${categoryId}"]`)?.closest('tr');
        if (row) {
            const badge = row.querySelector('.product-count');
            if (badge) {
                badge.textContent = newCount;
                badge.style.animation = 'pulse 0.3s ease-in-out';
            }
        }
    }

    /**
     * Recharge la page avec un message de succès
     */
    reloadWithMessage(message, type = 'success') {
        sessionStorage.setItem('flash_message', JSON.stringify({ message, type }));
        window.location.reload();
    }
}

// Styles d'animation supplémentaires injectés via JS
const additionalStyles = `
    @keyframes fadeOut {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(-20px); }
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
    
    .mobile-actions {
        flex-direction: column !important;
        gap: 0.5rem !important;
    }
    
    .mobile-actions .btn {
        justify-content: flex-start !important;
    }
`;

// Injection des styles
const styleSheet = document.createElement('style');
styleSheet.textContent = additionalStyles;
document.head.appendChild(styleSheet);

// Initialisation au chargement du DOM
document.addEventListener('DOMContentLoaded', () => {
    new CategoriesManager();
    
    // Gestion des messages flash depuis sessionStorage
    const flashMessage = sessionStorage.getItem('flash_message');
    if (flashMessage) {
        const { message, type } = JSON.parse(flashMessage);
        sessionStorage.removeItem('flash_message');
        
        // Attendre un peu pour que la page soit complètement chargée
        setTimeout(() => {
            const manager = new CategoriesManager();
            if (type === 'success') {
                manager.showSuccessMessage(message);
            } else {
                manager.showErrorMessage(message);
            }
        }, 100);
    }
});

// Export pour utilisation dans d'autres scripts
window.CategoriesManager = CategoriesManager;