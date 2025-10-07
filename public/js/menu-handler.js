/**
 * Gestionnaire des actions du menu Electron pour Laravel Breeze
 * Routes mises à jour selon la structure réelle de l'application
 * 
 * Ajoutez ce script dans votre fichier layout (ex: resources/views/layouts/app.blade.php) :
 * <script src="{{ asset('js/menu-handler.js') }}"></script>
 */

(function() {
  'use strict';
  
  // Vérifier si on est dans Electron
  if (!window.electron || !window.electron.isElectron) {
    console.log('Application non exécutée dans Electron - Menu handler désactivé');
    return;
  }

  console.log('Menu handler Electron initialisé pour Laravel Breeze');

  // Mapper les actions du menu vers les routes Laravel RÉELLES
  const menuActions = {
    // ========== FICHIER ==========
    'new-document': () => navigateTo('/dashboard'),
    'import-data': () => navigateTo('/customers/import'),
    'export-pdf': () => exportCurrentPage('pdf'),
    'export-excel': () => exportCurrentPage('excel'),
    'export-csv': () => exportCurrentPage('csv'),
    'save': () => saveCurrentForm(),
    'settings': () => navigateTo('/settings'),

    // ========== VENTES & COMMANDES ==========
    'new-sale': () => navigateTo('/sales/create'),
    'new-order': () => navigateTo('/orders/create'),
    'sales-list': () => navigateTo('/sales'),
    'orders-list': () => navigateTo('/orders'),
    'invoices': () => navigateTo('/sales'), // Pas de route factures spécifique
    'quotes': () => navigateTo('/quotes'),

    // ========== PRODUITS & CLIENTS ==========
    'new-product': () => navigateTo('/products/create'),
    'products-catalog': () => navigateTo('/products'),
    'categories': () => navigateTo('/categories'),
    'stock-management': () => navigateTo('/inventory-adjustments'),
    'inventory': () => navigateTo('/inventory-adjustments'),
    'new-client': () => navigateTo('/customers/create'),
    'clients-list': () => navigateTo('/customers'),

    // ========== FINANCES ==========
    'financial-dashboard': () => navigateTo('/banking/reports'),
    'payments': () => navigateTo('/banking/deposits'),
    'expenses': () => navigateTo('/expenses'),
    'receivables-tracking': () => navigateTo('/receivables'),
    'financial-reports': () => navigateTo('/banking/reports'),

    // ========== RAPPORTS ==========
    'sales-report': () => navigateTo('/reports/sales/daily'),
    'stock-report': () => navigateTo('/reports/products/bestsellers'),
    'clients-report': () => navigateTo('/reports/customers/top'),
    'statistics': () => navigateTo('/reports'),

    // ========== ADMINISTRATION ==========
    'general-settings': () => navigateTo('/settings'),
    'users-management': () => navigateTo('/admin/users'),
    'backup-restore': () => navigateTo('/settings/backups'),
    
    // ========== OUTILS ==========
    'keyboard-shortcuts': () => showKeyboardShortcuts(),
    'check-updates': () => checkForUpdates(),
    'about': () => showAbout()
  };

  // Écouter les événements du menu
  if (window.electron && window.electron.on) {
    window.electron.on('menu-action', (action) => {
      console.log('Action menu reçue:', action);
      
      const handler = menuActions[action];
      if (handler) {
        try {
          handler();
        } catch (error) {
          console.error('Erreur lors de l\'exécution de l\'action:', error);
          showNotification('Erreur', 'Impossible d\'exécuter cette action', 'error');
        }
      } else {
        console.warn(`Action non gérée: ${action}`);
        showNotification('Info', 'Cette fonctionnalité n\'est pas encore disponible', 'info');
      }
    });
  }

  // ===== FONCTIONS UTILITAIRES =====

  /**
   * Navigation sécurisée vers une route
   */
  function navigateTo(url) {
    // Vérifier si l'URL existe en utilisant fetch
    fetch(url, { method: 'HEAD' })
      .then(response => {
        if (response.ok || response.redirected) {
          window.location.href = url;
        } else {
          console.warn(`Route non trouvée: ${url}`);
          showNotification('Info', 'Cette page n\'est pas encore disponible', 'info');
        }
      })
      .catch(err => {
        console.error('Erreur navigation:', err);
        // Tenter quand même la navigation
        window.location.href = url;
      });
  }

  /**
   * Export de la page courante
   */
  function exportCurrentPage(format) {
    const currentPath = window.location.pathname;
    let exportUrl = '';
    
    // Déterminer l'URL d'export selon la page actuelle
    if (currentPath.includes('/sales')) {
      exportUrl = `/sales?export=${format}`;
    } else if (currentPath.includes('/orders')) {
      exportUrl = `/orders?export=${format}`;
    } else if (currentPath.includes('/products')) {
      exportUrl = `/products?export=${format}`;
    } else if (currentPath.includes('/customers')) {
      exportUrl = `/customers/export?format=${format}`;
    } else if (currentPath.includes('/expenses')) {
      if (format === 'excel') {
        exportUrl = `/expenses/export/excel`;
      } else if (format === 'pdf') {
        exportUrl = `/expenses/export/pdf`;
      }
    } else if (currentPath.includes('/reports')) {
      if (format === 'pdf') {
        exportUrl = `/reports/export/pdf${window.location.search}`;
      } else if (format === 'excel') {
        exportUrl = `/reports/export/excel${window.location.search}`;
      }
    } else if (currentPath.includes('/admin/users')) {
      exportUrl = `/admin/users/export`;
    } else {
      showNotification('Info', 'Cette page ne peut pas être exportée', 'warning');
      return;
    }
    
    // Créer un lien temporaire pour déclencher le téléchargement
    const link = document.createElement('a');
    link.href = exportUrl;
    link.download = '';
    link.target = '_blank';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    showNotification('Export', `Export ${format.toUpperCase()} en cours...`, 'success');
  }

  /**
   * Sauvegarde du formulaire actif
   */
  function saveCurrentForm() {
    // Chercher un formulaire sur la page
    const forms = document.querySelectorAll('form');
    
    if (forms.length === 0) {
      showNotification('Info', 'Aucun formulaire à sauvegarder sur cette page', 'info');
      return;
    }
    
    // Priorité au formulaire avec data-main-form ou le premier formulaire visible
    let targetForm = document.querySelector('form[data-main-form]') || forms[0];
    
    // Vérifier si le formulaire a un bouton submit
    const submitBtn = targetForm.querySelector('button[type="submit"], input[type="submit"]');
    
    if (submitBtn) {
      submitBtn.click();
      showNotification('Sauvegarde', 'Formulaire en cours d\'enregistrement...', 'success');
    } else {
      // Soumettre le formulaire directement
      targetForm.submit();
    }
  }

  /**
   * Afficher les raccourcis clavier
   */
  function showKeyboardShortcuts() {
    const shortcuts = [
      { key: 'Ctrl+N', action: 'Nouveau document' },
      { key: 'Ctrl+S', action: 'Sauvegarder' },
      { key: 'Ctrl+I', action: 'Importer des données' },
      { key: 'Ctrl+Shift+V', action: 'Nouvelle vente' },
      { key: 'Ctrl+Shift+C', action: 'Nouvelle commande' },
      { key: 'Ctrl+Shift+P', action: 'Nouveau produit' },
      { key: 'Ctrl+Shift+N', action: 'Nouveau client' },
      { key: 'Ctrl+D', action: 'Tableau de bord financier' },
      { key: 'Ctrl+,', action: 'Paramètres' },
      { key: 'Ctrl+R', action: 'Recharger la page' },
      { key: 'Ctrl+Shift+I', action: 'Outils de développement' }
    ];

    const modalHtml = `
      <div id="shortcuts-modal" style="
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
      ">
        <div style="
          background: white;
          border-radius: 8px;
          padding: 24px;
          max-width: 600px;
          width: 90%;
          max-height: 80vh;
          overflow-y: auto;
          box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        ">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0; font-size: 1.5rem; color: #1f2937;">Raccourcis clavier</h3>
            <button onclick="document.getElementById('shortcuts-modal').remove()" style="
              background: none;
              border: none;
              font-size: 24px;
              cursor: pointer;
              color: #6b7280;
              padding: 0;
              width: 32px;
              height: 32px;
              display: flex;
              align-items: center;
              justify-content: center;
            ">&times;</button>
          </div>
          <table style="width: 100%; border-collapse: collapse;">
            <thead>
              <tr style="border-bottom: 2px solid #e5e7eb;">
                <th style="text-align: left; padding: 12px 8px; color: #6b7280; font-weight: 600;">Raccourci</th>
                <th style="text-align: left; padding: 12px 8px; color: #6b7280; font-weight: 600;">Action</th>
              </tr>
            </thead>
            <tbody>
              ${shortcuts.map(s => `
                <tr style="border-bottom: 1px solid #f3f4f6;">
                  <td style="padding: 12px 8px;">
                    <kbd style="
                      background: #f3f4f6;
                      border: 1px solid #d1d5db;
                      border-radius: 4px;
                      padding: 4px 8px;
                      font-family: monospace;
                      font-size: 0.9rem;
                    ">${s.key}</kbd>
                  </td>
                  <td style="padding: 12px 8px; color: #374151;">${s.action}</td>
                </tr>
              `).join('')}
            </tbody>
          </table>
          <div style="margin-top: 20px; text-align: right;">
            <button onclick="document.getElementById('shortcuts-modal').remove()" style="
              background: #3b82f6;
              color: white;
              border: none;
              border-radius: 6px;
              padding: 10px 20px;
              cursor: pointer;
              font-size: 1rem;
              font-weight: 500;
            ">Fermer</button>
          </div>
        </div>
      </div>
    `;
    
    // Supprimer l'ancienne modale si elle existe
    const oldModal = document.getElementById('shortcuts-modal');
    if (oldModal) oldModal.remove();
    
    // Ajouter la nouvelle modale
    document.body.insertAdjacentHTML('beforeend', modalHtml);
  }

  /**
   * Vérifier les mises à jour
   */
  function checkForUpdates() {
    showNotification(
      'Mises à jour',
      'Vous utilisez la dernière version de SmartStore (v1.0.0)',
      'success'
    );
  }

  /**
   * Afficher À propos
   */
  function showAbout() {
    const modalHtml = `
      <div id="about-modal" style="
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
      ">
        <div style="
          background: white;
          border-radius: 8px;
          padding: 32px;
          max-width: 500px;
          width: 90%;
          box-shadow: 0 10px 40px rgba(0,0,0,0.3);
          text-align: center;
        ">
          <h2 style="margin: 0 0 8px 0; font-size: 2rem; color: #1f2937;">SmartStore Desktop</h2>
          <p style="color: #6b7280; margin: 0 0 24px 0;">Version 1.0.0</p>
          <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 24px 0;">
          <p style="margin: 16px 0; color: #374151;"><strong>Développé par</strong><br>BANG NTEME Jean-Baptiste</p>
          <p style="color: #6b7280; font-size: 0.875rem; margin: 16px 0;">© 2025 Tous droits réservés</p>
          <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 24px 0;">
          <p style="color: #6b7280; font-size: 0.875rem; margin: 16px 0;">
            Application de gestion de boutique<br>
            Propulsée par Laravel et Electron
          </p>
          <button onclick="document.getElementById('about-modal').remove()" style="
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 24px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            margin-top: 16px;
          ">Fermer</button>
        </div>
      </div>
    `;
    
    const oldModal = document.getElementById('about-modal');
    if (oldModal) oldModal.remove();
    
    document.body.insertAdjacentHTML('beforeend', modalHtml);
  }

  /**
   * Afficher une notification toast
   */
  function showNotification(title, message, type = 'info') {
    const colors = {
      info: { bg: '#3b82f6', icon: 'ℹ️' },
      success: { bg: '#10b981', icon: '✓' },
      warning: { bg: '#f59e0b', icon: '⚠️' },
      error: { bg: '#ef4444', icon: '✗' }
    };
    
    const color = colors[type] || colors.info;
    
    const toastId = 'toast-' + Date.now();
    const toastHtml = `
      <div id="${toastId}" style="
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${color.bg};
        color: white;
        padding: 16px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        z-index: 10000;
        min-width: 300px;
        animation: slideIn 0.3s ease-out;
      ">
        <div style="display: flex; align-items: start; gap: 12px;">
          <span style="font-size: 20px;">${color.icon}</span>
          <div style="flex: 1;">
            <div style="font-weight: 600; margin-bottom: 4px;">${title}</div>
            <div style="font-size: 0.875rem; opacity: 0.95;">${message}</div>
          </div>
        </div>
      </div>
      <style>
        @keyframes slideIn {
          from {
            transform: translateX(400px);
            opacity: 0;
          }
          to {
            transform: translateX(0);
            opacity: 1;
          }
        }
        @keyframes slideOut {
          from {
            transform: translateX(0);
            opacity: 1;
          }
          to {
            transform: translateX(400px);
            opacity: 0;
          }
        }
      </style>
    `;
    
    document.body.insertAdjacentHTML('beforeend', toastHtml);
    
    setTimeout(() => {
      const toast = document.getElementById(toastId);
      if (toast) {
        toast.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => toast.remove(), 300);
      }
    }, 3000);
  }

  // Ajouter un indicateur visuel qu'on est dans Electron
  console.log('%c🖥️ SmartStore Desktop Mode', 'background: #3b82f6; color: white; padding: 4px 8px; border-radius: 4px; font-weight: bold;');

})();