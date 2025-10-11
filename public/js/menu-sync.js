/**
 * menu-sync.js - Synchronisation entre menu Electron et menu web
 * @version 1.0.0
 */

class MenuSync {
    constructor() {
        this.isElectron = typeof window.electron !== 'undefined';
        this.init();
    }

    init() {
        if (this.isElectron) {
            console.log('🔄 Initialisation de la synchronisation des menus Electron');
            this.setupElectronMenuHandlers();
            this.setupWebMenuClickTracking();
        } else {
            console.log('🌐 Mode web uniquement - Menu Electron désactivé');
        }
    }

    /**
     * Configure les gestionnaires pour les clics du menu Electron
     */
    setupElectronMenuHandlers() {
        // Écouter les événements du menu Electron
        if (window.electron && window.electron.ipcRenderer) {
            // Menu Principal
            window.electron.ipcRenderer.on('menu-dashboard', () => this.navigate('/dashboard'));
            
            // Ventes & Commandes
            window.electron.ipcRenderer.on('menu-sales-create', () => this.navigate('/sales/create'));
            window.electron.ipcRenderer.on('menu-sales-list', () => this.navigate('/sales'));
            window.electron.ipcRenderer.on('menu-quotes-create', () => this.navigate('/quotes/create'));
            window.electron.ipcRenderer.on('menu-quotes-list', () => this.navigate('/quotes'));
            window.electron.ipcRenderer.on('menu-orders-create', () => this.navigate('/orders/create'));
            window.electron.ipcRenderer.on('menu-orders-list', () => this.navigate('/orders'));
            window.electron.ipcRenderer.on('menu-sales-returns', () => this.navigate('/sales/returns'));
            window.electron.ipcRenderer.on('menu-orders-returns', () => this.navigate('/orders-returns'));
            
            // Produits & Clients
            window.electron.ipcRenderer.on('menu-products-create', () => this.navigate('/products/create'));
            window.electron.ipcRenderer.on('menu-products-list', () => this.navigate('/products'));
            window.electron.ipcRenderer.on('menu-categories', () => this.navigate('/categories'));
            window.electron.ipcRenderer.on('menu-customers-create', () => this.navigate('/customers/create'));
            window.electron.ipcRenderer.on('menu-customers-list', () => this.navigate('/customers'));
            window.electron.ipcRenderer.on('menu-customers-groups', () => this.navigate('/customers/groups'));
            
            // Finances
            window.electron.ipcRenderer.on('menu-banking-deposits-create', () => this.navigate('/banking/deposits/create'));
            window.electron.ipcRenderer.on('menu-banking-deposits-list', () => this.navigate('/banking/deposits'));
            window.electron.ipcRenderer.on('menu-banking-accounts', () => this.navigate('/banking/accounts'));
            window.electron.ipcRenderer.on('menu-expenses-create', () => this.navigate('/expenses/create'));
            window.electron.ipcRenderer.on('menu-expenses-list', () => this.navigate('/expenses'));
            window.electron.ipcRenderer.on('menu-expense-categories', () => this.navigate('/expense-categories'));
            
            // Rapports & Admin
            window.electron.ipcRenderer.on('menu-reports-sales-daily', () => this.navigate('/reports/sales/daily'));
            window.electron.ipcRenderer.on('menu-reports-sales-monthly', () => this.navigate('/reports/sales/monthly'));
            window.electron.ipcRenderer.on('menu-reports-products', () => this.navigate('/reports/products/bestsellers'));
            window.electron.ipcRenderer.on('menu-reports-customers', () => this.navigate('/reports/customers/top'));
            window.electron.ipcRenderer.on('menu-admin-users', () => this.navigate('/admin/users'));
            window.electron.ipcRenderer.on('menu-admin-roles', () => this.navigate('/admin/roles'));
            
            // Profil & Paramètres
            window.electron.ipcRenderer.on('menu-settings', () => this.navigate('/settings'));
            window.electron.ipcRenderer.on('menu-profile', () => this.navigate('/profile'));
            window.electron.ipcRenderer.on('menu-logout', () => this.logout());
        }
    }

    /**
     * Suit les clics sur le menu web pour synchroniser avec Electron
     */
    setupWebMenuClickTracking() {
        // Surveiller tous les liens du menu navbar
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a.nav-link, a.dropdown-item');
            if (link && link.href) {
                const url = new URL(link.href);
                this.updateElectronMenuState(url.pathname);
            }
        });
    }

    /**
     * Met à jour l'état du menu Electron selon la route actuelle
     */
    updateElectronMenuState(pathname) {
        if (this.isElectron && window.electron && window.electron.ipcRenderer) {
            window.electron.ipcRenderer.send('update-menu-state', {
                currentPath: pathname,
                timestamp: Date.now()
            });
        }
    }

    /**
     * Navigation centralisée
     */
    navigate(url) {
        // Vérifier si c'est une URL relative ou absolue
        if (!url.startsWith('http')) {
            url = window.location.origin + url;
        }
        
        console.log('🔗 Navigation vers:', url);
        window.location.href = url;
    }

    /**
     * Gère la déconnexion
     */
    logout() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/logout';
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = '_token';
            input.value = csrfToken.content;
            form.appendChild(input);
        }
        
        document.body.appendChild(form);
        form.submit();
    }

    /**
     * Masque/affiche le menu web selon les préférences
     */
    toggleWebMenu(show) {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            navbar.style.display = show ? 'flex' : 'none';
        }
    }

    /**
     * Détecte la route actuelle et synchronise
     */
    syncCurrentRoute() {
        const currentPath = window.location.pathname;
        this.updateElectronMenuState(currentPath);
    }
}

// Initialisation automatique
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.menuSync = new MenuSync();
        window.menuSync.syncCurrentRoute();
    });
} else {
    window.menuSync = new MenuSync();
    window.menuSync.syncCurrentRoute();
}

// Export pour utilisation externe
if (typeof module !== 'undefined' && module.exports) {
    module.exports = MenuSync;
}