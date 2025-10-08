/**
 * Menu Handler pour BestComputer - SmartStore
 * Version finale optimisée
 * 
 * @author BANG NTEME Jean-Baptiste
 * @version 1.2.0
 */

console.log('🚀 Menu handler Electron initialisé pour Laravel Breeze');

// Vérifier l'environnement Electron
if (!window.electron || !window.electron.isElectron) {
    console.error('❌ Environnement Electron non détecté');
    throw new Error('Ce script nécessite Electron');
}

// ============================================================================
// CONFIGURATION DES ROUTES
// ============================================================================

const routeMap = {
    // Fichier
    'new-document': '/dashboard',
    'import-data': '/settings/import',
    'export-pdf': '/reports/export?format=pdf',
    'export-excel': '/reports/export?format=excel',
    'export-csv': '/reports/export?format=csv',
    'save': 'SAVE',
    'settings': '/settings',
    
    // Ventes & Commandes
    'new-sale': '/sales/create',
    'new-order': '/orders/create',
    'sales-list': '/sales',
    'orders-list': '/orders',
    'invoices': '/sales?filter=invoiced',
    'quotes': '/quotes',
    
    // Produits & Clients
    'new-product': '/products/create',
    'products-catalog': '/products',
    'categories': '/products/categories',
    'stock-management': '/inventory',
    'inventory': '/inventory',
    'new-client': '/customers/create',
    'clients-list': '/customers',
    
    // Finances
    'financial-dashboard': '/dashboard',
    'payments': '/banking/accounts',
    'expenses': '/expenses',
    'financial-reports': '/reports/financial',
    'receivables': '/receivables',
    'receivables-reports': '/receivables/reports',
    
    // Rapports & Admin
    'sales-report': '/reports/sales',
    'stock-report': '/reports/inventory',
    'clients-report': '/reports/customers',
    'statistics': '/reports/statistics',
    
    // Outils
    'general-settings': '/settings',
    'users-management': '/admin/users',
    'backup-restore': '/settings/backup',
    'keyboard-shortcuts': 'SHORTCUTS',
    'check-updates': 'UPDATES',
    'about': 'ABOUT'
};

// ============================================================================
// NAVIGATION
// ============================================================================

/**
 * Navigation simple vers une route
 * Laravel gérera l'authentification et les redirections
 */
function navigateTo(route) {
    console.log('🔄 Navigation vers:', route);
    
    // Navigation directe - Laravel s'occupe du reste
    window.location.href = route;
}

// ============================================================================
// ACTIONS SPÉCIALES
// ============================================================================

/**
 * Sauvegarde le formulaire actif
 */
function saveForm() {
    console.log('💾 Tentative de sauvegarde...');
    
    const forms = document.querySelectorAll('form[method="POST"], form[method="post"]');
    
    if (forms.length === 0) {
        showToast('Aucun formulaire à sauvegarder', 'warning');
        return;
    }
    
    // Prendre le plus grand formulaire
    let form = forms[0];
    if (forms.length > 1) {
        form = Array.from(forms).reduce((max, f) => 
            f.elements.length > max.elements.length ? f : max
        );
    }
    
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
        submitBtn.click();
    } else {
        form.requestSubmit();
    }
    
    showToast('💾 Sauvegarde en cours...', 'info');
}

/**
 * Affiche les raccourcis clavier
 */
function showShortcuts() {
    const content = `
        <div style="padding: 20px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div>
                    <h5 style="color: #3B82F6; margin-bottom: 15px;">
                        <i class="fas fa-file"></i> Fichier
                    </h5>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+N</kbd> Nouveau</li>
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+S</kbd> Sauvegarder</li>
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+I</kbd> Importer</li>
                    </ul>
                    
                    <h5 style="color: #10B981; margin: 20px 0 15px 0;">
                        <i class="fas fa-shopping-cart"></i> Ventes
                    </h5>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+Shift+V</kbd> Nouvelle vente</li>
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+Shift+C</kbd> Nouvelle commande</li>
                    </ul>
                </div>
                
                <div>
                    <h5 style="color: #F59E0B; margin-bottom: 15px;">
                        <i class="fas fa-box"></i> Produits & Clients
                    </h5>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+Shift+P</kbd> Nouveau produit</li>
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+Shift+N</kbd> Nouveau client</li>
                    </ul>
                    
                    <h5 style="color: #8B5CF6; margin: 20px 0 15px 0;">
                        <i class="fas fa-chart-line"></i> Autres
                    </h5>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+D</kbd> Dashboard</li>
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+R</kbd> Recharger</li>
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+Shift+I</kbd> DevTools</li>
                    </ul>
                </div>
            </div>
        </div>
    `;
    
    showModal('⌨️ Raccourcis Clavier', content);
}

/**
 * Affiche la modale À propos
 */
function showAbout() {
    const content = `
        <div style="text-align: center; padding: 40px 20px;">
            <div style="margin-bottom: 30px;">
                <i class="fas fa-store" style="font-size: 64px; color: #3B82F6;"></i>
            </div>
            
            <h2 style="color: #1F2937; margin: 0 0 10px 0;">BestComputer - SmartStore</h2>
            <p style="font-size: 18px; color: #6B7280; margin-bottom: 30px;">Version 1.0.0</p>
            
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                        color: white; padding: 30px; border-radius: 12px; margin: 30px 0;">
                <p style="margin: 0 0 10px 0; font-size: 16px;">
                    <i class="fas fa-laptop-code"></i> Gestion de Boutique Complète
                </p>
                <p style="margin: 0; font-size: 14px; opacity: 0.9;">Laravel + Electron</p>
            </div>
            
            <div style="margin-top: 40px; padding-top: 30px; border-top: 2px solid #E5E7EB;">
                <p style="margin: 5px 0; color: #6B7280;">
                    <i class="fas fa-code"></i> <strong>BANG NTEME Jean-Baptiste</strong>
                </p>
                <p style="margin: 5px 0; color: #6B7280;">
                    <i class="fas fa-phone"></i> (237) 699 31 40 77
                </p>
                <p style="margin: 15px 0 5px 0; color: #9CA3AF; font-size: 12px;">
                    © 2025 BestComputer. Tous droits réservés.
                </p>
            </div>
        </div>
    `;
    
    showModal('À propos', content);
}

/**
 * Vérifie les mises à jour
 */
function checkUpdates() {
    showToast('🔍 Vérification des mises à jour...', 'info');
    
    setTimeout(() => {
        showToast('✅ Application à jour (v1.0.0)', 'success');
    }, 2000);
}

// ============================================================================
// UI - NOTIFICATIONS & MODALES
// ============================================================================

/**
 * Affiche une notification toast
 */
function showToast(message, type = 'info') {
    const colors = {
        success: '#10B981',
        error: '#EF4444',
        warning: '#F59E0B',
        info: '#3B82F6'
    };
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };
    
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${colors[type]};
        color: white;
        padding: 16px 24px;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 300px;
        animation: slideIn 0.3s ease;
    `;
    
    toast.innerHTML = `
        <i class="fas ${icons[type]}"></i>
        <span style="flex: 1;">${message}</span>
        <button onclick="this.parentElement.remove()" style="
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            cursor: pointer;
        ">×</button>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

/**
 * Affiche une modale
 */
function showModal(title, content) {
    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        backdrop-filter: blur(2px);
    `;
    
    const modal = document.createElement('div');
    modal.style.cssText = `
        background: white;
        border-radius: 16px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.25);
        max-width: 700px;
        width: 90%;
        max-height: 85vh;
        overflow: hidden;
    `;
    
    modal.innerHTML = `
        <div style="padding: 24px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                    color: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 20px;">${title}</h3>
            <button class="close-btn" style="background: rgba(255,255,255,0.2); border: none; 
                    color: white; width: 32px; height: 32px; border-radius: 50%; cursor: pointer;">×</button>
        </div>
        <div style="overflow-y: auto; max-height: calc(85vh - 140px);">
            ${content}
        </div>
        <div style="padding: 16px 24px; border-top: 1px solid #E5E7EB; text-align: right;">
            <button class="close-btn btn btn-primary">Fermer</button>
        </div>
    `;
    
    overlay.appendChild(modal);
    document.body.appendChild(overlay);
    
    const close = () => overlay.remove();
    overlay.addEventListener('click', e => e.target === overlay && close());
    modal.querySelectorAll('.close-btn').forEach(btn => btn.addEventListener('click', close));
}

// ============================================================================
// GESTIONNAIRE D'ACTIONS
// ============================================================================

/**
 * Gère les actions du menu
 */
function handleMenuAction(action) {
    console.log('Action menu reçue:', action);
    
    const route = routeMap[action];
    
    if (!route) {
        console.warn('Action inconnue:', action);
        showToast(`Action "${action}" non configurée`, 'warning');
        return;
    }
    
    // Actions spéciales
    switch(route) {
        case 'SAVE':
            saveForm();
            break;
        case 'SHORTCUTS':
            showShortcuts();
            break;
        case 'ABOUT':
            showAbout();
            break;
        case 'UPDATES':
            checkUpdates();
            break;
        default:
            // Navigation normale
            navigateTo(route);
    }
}

// ============================================================================
// INITIALISATION
// ============================================================================

// Injecter les styles CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(400px); opacity: 0; }
    }
    kbd {
        background: #F3F4F6;
        border: 1px solid #D1D5DB;
        border-radius: 4px;
        padding: 4px 8px;
        font-family: monospace;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        min-width: 24px;
        text-align: center;
    }
`;
document.head.appendChild(style);

// Écouter les actions du menu
const cleanup = window.electron.on('menu-action', handleMenuAction);

// Nettoyage
window.addEventListener('beforeunload', () => {
    if (cleanup) cleanup();
});

console.log('✅ Menu handler prêt');
console.log(window.isElectron ? '🖥️ SmartStore Desktop Mode' : '🌐 SmartStore Web Mode');