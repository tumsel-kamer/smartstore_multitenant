/**
 * Menu Handler - SmartStore
 * Synchronise les permissions Laravel avec le menu Electron
 * @version 2.2.1 - FIX: Éviter les conflits avec dropdowns Bootstrap
 */

(function() {
  'use strict';

  // Vérifier si on est dans Electron
  if (!window.electron || !window.electron.isElectron) {
    console.log('⛔ Non exécuté dans Electron, menu-handler désactivé');
    return;
  }

  console.log('✅ Menu Handler initialisé');

  /**
   * Récupère les permissions depuis l'API Laravel
   */
  async function fetchUserPermissions() {
    try {
      console.log('📡 Récupération des permissions utilisateur...');
      
      const response = await fetch('/api/v1/menu/permissions', {
        method: 'GET',
        credentials: 'include',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      if (!response.ok) {
        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
      }

      const data = await response.json();
      console.log('✅ Permissions reçues:', data);
      
      return {
        permissions: data.permissions || [],
        roles: data.roles || []
      };

    } catch (error) {
      console.error('⛔ Erreur récupération permissions:', error);
      return { permissions: [], roles: [] };
    }
  }

  /**
   * Met à jour le menu Electron avec les permissions
   */
  async function updateElectronMenu() {
    console.log('🔄 Mise à jour du menu Electron...');
    
    const { permissions, roles } = await fetchUserPermissions();
    
    console.log(`📋 Envoi de ${permissions.length} permissions et ${roles.length} rôles`);
    
    if (window.electron && window.electron.updateMenuPermissions) {
      window.electron.updateMenuPermissions(permissions, roles);
      console.log('✅ Menu Electron mis à jour');
    } else {
      console.error('⛔ window.electron.updateMenuPermissions non disponible');
    }
  }

  /**
   * Synchronise le menu au chargement de la page
   */
  function syncMenuOnPageLoad() {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', updateElectronMenu);
    } else {
      setTimeout(updateElectronMenu, 100);
    }
  }

  /**
   * Écouter les événements de connexion/déconnexion
   * 🔥 FIX: Empêcher la propagation pour ne pas interférer avec les dropdowns
   */
  function listenForAuthChanges() {
    // Déconnexion - 🔥 UTILISER CAPTURE PHASE + stopPropagation sélectif
    document.addEventListener('click', (e) => {
      // 🔥 IGNORER les clics sur les dropdowns Bootstrap
      if (e.target.closest('.dropdown-menu') || e.target.closest('[data-bs-toggle="dropdown"]')) {
        return; // Ne rien faire pour les dropdowns
      }

      const logoutBtn = e.target.closest('form[action*="logout"]');
      if (logoutBtn) {
        console.log('🚪 Déconnexion détectée, réinitialisation du menu');
        setTimeout(() => {
          if (window.electron && window.electron.updateMenuPermissions) {
            window.electron.updateMenuPermissions([], []);
          }
        }, 500);
      }
    }, false); // 🔥 Phase bubble (pas capture)

    // Navigation (Turbo/Livewire)
    document.addEventListener('turbo:load', () => {
      console.log('🔄 Navigation détectée (Turbo), sync menu');
      updateElectronMenu();
    });

    document.addEventListener('livewire:navigated', () => {
      console.log('🔄 Navigation détectée (Livewire), sync menu');
      updateElectronMenu();
    });
  }

  /**
   * Écouter les demandes de rafraîchissement depuis Electron
   */
  function listenForElectronTriggers() {
    if (window.electron && window.electron.on) {
      window.electron.on('trigger-menu-sync', () => {
        console.log('🎯 Sync menu demandé par Electron');
        updateElectronMenu();
      });

      window.electron.on('menu-action', (action) => {
        console.log('🎬 Action menu reçue:', action);
        handleMenuAction(action);
      });
    }
  }

  /**
   * Gère les actions du menu Electron
   */
  function handleMenuAction(action) {
    console.log(`🎯 Traitement de l'action: ${action}`);
    
    const routes = {
      // Dashboard
      'dashboard': '/dashboard',
      
      // Ventes
      'new-sale': '/sales/create',
      'sales-list': '/sales',
      'sales-returns': '/sales/returns',
      
      // Commandes
      'new-order': '/orders/create',
      'orders-list': '/orders',
      'orders-returns': '/orders-returns',
      
      // Produits
      'new-product': '/products/create',
      'products-catalog': '/products',
      'categories': '/categories',
      'products-trashed': '/products/trashed',
      'inventory-adjustments': '/inventory-adjustments',
      
      // Clients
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
      
      // Devis
      'quotes': '/quotes',
      
      // Rapports
      'reports-index': '/reports',
      'sales-daily': '/reports/sales/daily',
      'sales-monthly': '/reports/sales/monthly',
      'products-bestsellers': '/reports/products/bestsellers',
      'customers-top': '/reports/customers/top',
      'expenses-monthly': '/reports/expenses/monthly',
      'expenses-yearly': '/reports/expenses/yearly',
      'expenses-by-category': '/reports/expenses/category',
      
      // Admin
      'users-management': '/admin/users',
      'roles-management': '/admin/roles',
      'settings': '/settings',
      'backup-restore': '/settings/backups',
      
      // Exports
      'export-reports-pdf': () => window.open('/reports/export/pdf', '_blank'),
      'export-reports-excel': () => window.open('/reports/export/excel', '_blank'),
      'export-customers': () => window.open('/customers/export', '_blank'),
      'export-customers-excel': '/customers/export',
      'export-expenses-excel': () => window.open('/expenses/export/excel', '_blank'),
      'import-customers': '/customers/import',
      
      // Actions spéciales
      'refresh-menu': () => updateElectronMenu(),
      'save': () => {
        const form = document.querySelector('form');
        if (form) {
          form.requestSubmit();
        } else {
          console.warn('⚠️ Aucun formulaire trouvé pour sauvegarder');
        }
      },
      'clear-cache': '/settings/clear-cache',
    };

    const route = routes[action];
    
    if (typeof route === 'function') {
      console.log(`🔧 Exécution de la fonction pour: ${action}`);
      route();
    } else if (route) {
      console.log(`🔗 Navigation vers: ${route}`);
      
      if (window.Turbo && window.Turbo.visit) {
        console.log('✅ Navigation via Turbo');
        window.Turbo.visit(route);
      } else {
        console.log('⚠️ Turbo non disponible, navigation standard');
        window.location.href = route;
      }
    } else {
      console.warn(`⚠️ Action non gérée: ${action}`);
    }
  }

  // Vérifier que le script ne s'exécute pas plusieurs fois
  if (window.SmartStoreMenuInitialized) {
    console.warn('⚠️ Menu Handler déjà initialisé, arrêt');
    return;
  }
  window.SmartStoreMenuInitialized = true;

  // Initialisation
  console.log('🚀 Démarrage du Menu Handler');
  syncMenuOnPageLoad();
  listenForAuthChanges();
  listenForElectronTriggers();

  // API publique
  window.SmartStoreMenu = {
    update: updateElectronMenu,
    version: '2.2.1'
  };

  console.log('✅ Menu Handler prêt');

})();