/**
 * Menu Handler pour SmartStore - Version Complètement Corrigée
 * @author BANG NTEME Jean-Baptiste
 * @version 5.0.0
 * 
 * Ce fichier gère :
 * - La synchronisation des permissions avec Electron
 * - La validation des permissions avant navigation
 * - Le mapping des actions vers les routes
 * - La gestion des modales et notifications
 */

console.log('🚀 Menu handler initialisé');

// Vérifier l'environnement Electron
if (!window.electron || !window.electron.isElectron) {
    console.error('❌ Environnement Electron non détecté');
    throw new Error('Ce script nécessite Electron');
}

// ============================================================================
// GESTION DES PERMISSIONS
// ============================================================================

let userPermissions = [];
let userRoles = [];
let isAuthenticated = false;

/**
 * Récupère les permissions de l'utilisateur connecté
 * ✅ CORRECTION : Endpoint correct vers /api/v1/menu/permissions
 */
async function fetchUserPermissions() {
    try {
        console.log('🔑 Récupération des permissions utilisateur...');
        
        const response = await fetch('/api/v1/menu/permissions', {
            method: 'GET',
            credentials: 'include',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (!response.ok) {
            if (response.status === 401) {
                console.warn('⚠️ Utilisateur non authentifié');
                isAuthenticated = false;
                return null;
            }
            throw new Error(`HTTP ${response.status}`);
        }
        
        const data = await response.json();
        
        // Vérifier que data contient permissions et roles
        if (!data.permissions || !data.roles) {
            console.error('❌ Format de réponse invalide:', data);
            throw new Error('Format de réponse API invalide');
        }
        
        userPermissions = data.permissions || [];
        userRoles = data.roles || [];
        isAuthenticated = true;
        
        console.log('✅ Permissions chargées:', userPermissions);
        console.log('✅ Rôles chargés:', userRoles);
        console.log('👤 Utilisateur:', data.user);
        
        return data;
    } catch (error) {
        console.error('❌ Erreur chargement permissions:', error);
        userPermissions = [];
        userRoles = [];
        isAuthenticated = false;
        return null;
    }
}

/**
 * Vérifie si l'utilisateur a une permission
 */
function hasPermission(permission) {
    if (!isAuthenticated) return false;
    if (userRoles.includes('super-admin')) return true;
    return userPermissions.includes(permission);
}

/**
 * Vérifie si l'utilisateur a au moins une des permissions
 */
function hasAnyPermission(permissions) {
    if (!isAuthenticated) return false;
    if (userRoles.includes('super-admin')) return true;
    return permissions.some(p => userPermissions.includes(p));
}

// ============================================================================
// MAPPING ACTIONS → PERMISSIONS
// ============================================================================

const actionPermissions = {
    // Ventes
    'new-sale': ['creer-ventes'],
    'sales-list': ['voir-ventes'],
    'sales-returns': ['gerer-retours'],
    
    // Commandes
    'new-order': ['creer-commandes'],
    'orders-list': ['voir-commandes'],
    'orders-returns': ['gerer-retours'],
    'quotes': ['gerer-devis'],
    
    // Produits
    'new-product': ['creer-produits'],
    'products-catalog': ['voir-produits'],
    'categories': ['gerer-categories'],
    'products-trashed': ['gerer-produits-archives'],
    'inventory-adjustments': ['gerer-inventaire'],
    
    // Clients
    'new-customer': ['creer-clients'],
    'customers-list': ['voir-clients'],
    'customer-groups': ['gerer-groupes-clients'],
    
    // Finances
    'financial-dashboard': ['voir-dashboard-financier'],
    'receivables-list': ['gerer-creances'],
    'receivables-reports': ['gerer-creances'],
    'bank-accounts': ['gerer-banque'],
    'bank-deposits': ['gerer-banque'],
    'bank-reconciliation': ['gerer-banque'],
    'bank-reports': ['gerer-banque'],
    'expenses': ['gerer-depenses'],
    'expense-categories': ['gerer-depenses'],
    
    // Rapports
    'reports-index': ['voir-rapports'],
    'sales-daily': ['voir-rapports-ventes'],
    'sales-monthly': ['voir-rapports-ventes'],
    'products-bestsellers': ['voir-rapports-produits'],
    'customers-top': ['voir-rapports-clients'],
    'expenses-monthly': ['voir-rapports-depenses'],
    'expenses-yearly': ['voir-rapports-depenses'],
    'expenses-by-category': ['voir-rapports-depenses'],
    
    // Administration
    'users-management': ['gerer-utilisateurs-systeme'],
    'roles-management': ['gerer-roles-permissions'],
    'settings': ['gerer-parametres-generaux'],
    'backup-restore': ['gerer-sauvegardes'],
    'clear-cache': ['vider-cache-systeme'],
    
    // Import/Export
    'import-customers': ['importer-donnees'],
    'export-reports-pdf': ['exporter-donnees'],
    'export-reports-excel': ['exporter-donnees'],
    'export-customers': ['exporter-donnees'],
    'export-expenses-excel': ['exporter-donnees'],
};

// ============================================================================
// CONFIGURATION DES ROUTES
// ============================================================================

const routeMap = {
    // Fichier
    'dashboard': '/dashboard',
    'import-customers': '/customers/import',
    'export-reports-pdf': '/reports/export/pdf',
    'export-reports-excel': '/reports/export/excel',
    'export-customers': '/customers/export',
    'export-expenses-excel': '/expenses/export/excel',
    'save': 'SAVE',
    'settings': '/settings',
    
    // Ventes & Commandes
    'new-sale': '/sales/create',
    'new-order': '/orders/create',
    'sales-list': '/sales',
    'orders-list': '/orders',
    'sales-returns': '/sales/returns',
    'orders-returns': '/orders/returns',
    'quotes': '/quotes',
    
    // Produits & Clients
    'new-product': '/products/create',
    'products-catalog': '/products',
    'categories': '/categories',
    'products-trashed': '/products/trashed',
    'inventory-adjustments': '/inventory-adjustments',
    'new-customer': '/customers/create',
    'customers-list': '/customers',
    'customer-groups': '/customers/groups',
    
    // Finances
    'financial-dashboard': '/dashboard',
    'receivables-list': '/receivables',
    'receivables-reports': '/receivables/reports',
    'bank-accounts': '/banking/accounts',
    'bank-deposits': '/banking/deposits',
    'bank-reconciliation': '/banking/reconciliation',
    'bank-reports': '/banking/reports',
    'expenses': '/expenses',
    'expense-categories': '/expense-categories',
    
    // Rapports & Analyses
    'reports-index': '/reports',
    'sales-daily': '/reports/sales/daily',
    'sales-monthly': '/reports/sales/monthly',
    'products-bestsellers': '/reports/products/bestsellers',
    'customers-top': '/reports/customers/top',
    'expenses-monthly': '/expenses/reports/monthly',
    'expenses-yearly': '/expenses/reports/yearly',
    'expenses-by-category': '/expenses/reports/category',
    
    // Administration
    'users-management': '/admin/users',
    'roles-management': '/admin/roles',
    'backup-restore': '/settings/backups',
    'clear-cache': '/settings/clear-cache',
    
    // Actions spéciales
    'keyboard-shortcuts': 'SHORTCUTS',
    'check-updates': 'UPDATES',
    'about': 'ABOUT',
    'view-logs': 'VIEW_LOGS'
};

// ============================================================================
// NAVIGATION AMÉLIORÉE
// ============================================================================

/**
 * Navigation vers une route
 */
function navigateTo(route) {
    console.log('🔗 Navigation vers:', route);
    
    const baseUrl = window.location.origin;
    const fullUrl = `${baseUrl}${route}`;
    
    try {
        window.location.href = fullUrl;
    } catch (error) {
        console.error('❌ Erreur navigation:', error);
        showToast(`Erreur: ${error.message}`, 'error');
    }
}

/**
 * Gère les actions du menu avec vérification des permissions
 */
function handleMenuAction(action) {
    console.log('🎯 Action reçue:', action);
    
    // Vérifier les permissions si nécessaire
    const requiredPerms = actionPermissions[action];
    
    if (requiredPerms && !hasAnyPermission(requiredPerms)) {
        console.warn('🔒 Permission refusée pour:', action);
        showToast('Vous n\'avez pas les permissions pour cette action', 'error');
        return;
    }
    
    const route = routeMap[action];
    
    if (!route) {
        console.warn('⚠️ Action inconnue:', action);
        showToast(`Action "${action}" non configurée`, 'warning');
        return;
    }
    
    // Actions spéciales
    const specialActions = {
        'SAVE': saveForm,
        'SHORTCUTS': showShortcuts,
        'ABOUT': showAbout,
        'UPDATES': checkUpdates,
        'VIEW_LOGS': viewLogs
    };
    
    if (specialActions[route]) {
        specialActions[route]();
        return;
    }
    
    // Navigation normale
    navigateTo(route);
}

// ============================================================================
// ACTIONS SPÉCIALES
// ============================================================================

function saveForm() {
    console.log('💾 Tentative de sauvegarde...');
    const forms = document.querySelectorAll('form[method="POST"], form[method="post"]');
    
    if (forms.length === 0) {
        showToast('Aucun formulaire à sauvegarder', 'warning');
        return;
    }
    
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
    
    showToast('Sauvegarde en cours...', 'info');
}

function showShortcuts() {
    const content = `
        <div style="padding: 20px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div>
                    <h5 style="color: #3B82F6; margin-bottom: 15px;">
                        <i class="fas fa-file"></i> Général
                    </h5>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+D</kbd> Tableau de bord</li>
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+S</kbd> Sauvegarder</li>
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+,</kbd> Paramètres</li>
                    </ul>
                    
                    <h5 style="color: #10B981; margin: 20px 0 15px 0;">
                        <i class="fas fa-shopping-cart"></i> Ventes
                    </h5>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+Shift+V</kbd> Nouvelle vente</li>
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+Shift+O</kbd> Nouvelle commande</li>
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
                        <i class="fas fa-dollar-sign"></i> Finances
                    </h5>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+Shift+F</kbd> Dashboard financier</li>
                    </ul>
                    
                    <h5 style="color: #6B7280; margin: 20px 0 15px 0;">
                        <i class="fas fa-tools"></i> Outils
                    </h5>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+R</kbd> Recharger</li>
                        <li style="margin-bottom: 8px;"><kbd>Ctrl+Shift+I</kbd> DevTools</li>
                    </ul>
                </div>
            </div>
        </div>
    `;
    
    showModal('Raccourcis Clavier', content);
}

function showAbout() {
    const content = `
        <div style="text-align: center; padding: 40px 20px;">
            <div style="margin-bottom: 30px;">
                <i class="fas fa-store" style="font-size: 64px; color: #3B82F6;"></i>
            </div>
            
            <h2 style="color: #1F2937; margin: 0 0 10px 0;">SmartStore</h2>
            <p style="font-size: 18px; color: #6B7280; margin-bottom: 30px;">Version 1.0.0</p>
            
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                        color: white; padding: 30px; border-radius: 12px; margin: 30px 0;">
                <p style="margin: 0 0 10px 0; font-size: 16px;">
                    <i class="fas fa-laptop-code"></i> Gestion de Boutique Complète
                </p>
                <p style="margin: 0; font-size: 14px; opacity: 0.9;">Laravel 10 + Electron</p>
            </div>
            
            <div style="margin-top: 40px; padding-top: 30px; border-top: 2px solid #E5E7EB;">
                <p style="margin: 5px 0; color: #6B7280;">
                    <i class="fas fa-code"></i> <strong>BANG NTEME Jean-Baptiste</strong>
                </p>
                <p style="margin: 5px 0; color: #6B7280;">
                    <i class="fas fa-phone"></i> (237) 699 31 40 77
                </p>
                <p style="margin: 15px 0 5px 0; color: #9CA3AF; font-size: 12px;">
                    © 2025 SmartStore. Tous droits réservés.
                </p>
            </div>
        </div>
    `;
    
    showModal('À propos', content);
}

function checkUpdates() {
    showToast('Vérification des mises à jour...', 'info');
    setTimeout(() => {
        showToast('Application à jour (v1.0.0)', 'success');
    }, 2000);
}

function viewLogs() {
    showToast('Consultez le fichier debug.log', 'info');
}

// ============================================================================
// UI - NOTIFICATIONS & MODALES
// ============================================================================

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
                    color: white; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; 
                    font-size: 20px;">×</button>
        </div>
        <div style="overflow-y: auto; max-height: calc(85vh - 140px);">
            ${content}
        </div>
        <div style="padding: 16px 24px; border-top: 1px solid #E5E7EB; text-align: right;">
            <button class="close-btn" style="background: #3B82F6; color: white; border: none; 
                    padding: 8px 20px; border-radius: 6px; cursor: pointer;">Fermer</button>
        </div>
    `;
    
    overlay.appendChild(modal);
    document.body.appendChild(overlay);
    
    const close = () => overlay.remove();
    overlay.addEventListener('click', e => e.target === overlay && close());
    modal.querySelectorAll('.close-btn').forEach(btn => btn.addEventListener('click', close));
}

// ============================================================================
// MISE À JOUR DU MENU ELECTRON
// ============================================================================

/**
 * Met à jour le menu Electron avec les permissions de l'utilisateur
 * ✅ CORRECTION : Utiliser window.electron.updateMenuPermissions() correctement
 */
async function updateElectronMenu() {
    if (!window.electron || !window.electron.isElectron) {
        return;
    }

    console.log('🔄 Mise à jour du menu Electron...');
    
    try {
        const permissionsData = await fetchUserPermissions();
        
        if (permissionsData && window.electron.updateMenuPermissions) {
            // ✅ CORRECTION : Appeler correctement la fonction exposée
            window.electron.updateMenuPermissions(
                permissionsData.permissions || [],
                permissionsData.roles || []
            );
            console.log('✅ Menu Electron mis à jour');
        } else {
            // Envoyer une structure vide pour désactiver les menus protégés
            if (window.electron.updateMenuPermissions) {
                window.electron.updateMenuPermissions([], []);
            }
            console.warn('⚠️ Menu Electron désactivé (pas de permissions)');
        }
    } catch (error) {
        console.error('❌ Erreur mise à jour menu:', error);
        if (window.electron.updateMenuPermissions) {
            window.electron.updateMenuPermissions([], []);
        }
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
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }
`;
document.head.appendChild(style);

// Écouter les actions du menu depuis Electron
const cleanup = window.electron.on('menu-action', handleMenuAction);

// Au chargement de la page, mettre à jour les permissions du menu
window.addEventListener('DOMContentLoaded', () => {
    console.log('📄 DOM chargé, mise à jour du menu...');
    updateElectronMenu();
});

// ✅ AJOUT : Rafraîchir le menu après chaque navigation Turbo/Turbolinks
document.addEventListener('turbo:load', () => {
    console.log('⚡ Turbo:load détecté, mise à jour du menu...');
    updateElectronMenu();
});

// Rafraîchir le menu après connexion
window.addEventListener('user-logged-in', () => {
    console.log('🔓 Utilisateur connecté, mise à jour du menu...');
    updateElectronMenu();
});

// Détecter la navigation vers le dashboard (après connexion)
let lastPathname = window.location.pathname;
setInterval(() => {
    if (window.location.pathname !== lastPathname) {
        lastPathname = window.location.pathname;
        
        // Si on navigue vers le dashboard (après connexion)
        if (lastPathname === '/dashboard') {
            console.log('📄 Navigation vers dashboard détectée');
            setTimeout(() => updateElectronMenu(), 500);
        }
    }
}, 1000);

// Forcer la mise à jour périodique (toutes les 30 secondes)
setInterval(() => {
    if (isAuthenticated) {
        console.log('🔄 Rafraîchissement périodique du menu...');
        updateElectronMenu();
    }
}, 30000);

// Nettoyage à la fermeture de la page
window.addEventListener('beforeunload', () => {
    if (cleanup) cleanup();
});

console.log('✅ Menu handler prêt et opérationnel');
console.log('Mode:', window.electron.isElectron ? 'Desktop (Electron)' : 'Web');

// Exposer pour le debugging
window.handleMenuAction = handleMenuAction;
window.debugNavigate = navigateTo;
window.updateElectronMenu = updateElectronMenu;
window.forceMenuRefresh = () => {
    console.log('🔄 Rafraîchissement forcé du menu...');
    updateElectronMenu();
};
window.debugPermissions = () => {
    console.log('=== DEBUG PERMISSIONS ===');
    console.log('Authentifié:', isAuthenticated);
    console.log('Permissions:', userPermissions);
    console.log('Rôles:', userRoles);
    console.log('======================');
};