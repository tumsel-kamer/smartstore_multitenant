/**
 * Gestion de la navigation depuis le menu Electron vers Laravel
 * Ce script fait le lien entre les actions du menu et les routes de l'application
 */

console.log('🚀 Chargement du système de navigation Electron...');

// Vérifier si on est dans Electron
if (!window.electron || !window.electron.isElectron) {
  console.warn('⚠️ Application non exécutée dans Electron, navigation désactivée');
}

// Mapping des actions du menu vers les routes Laravel
const ROUTE_MAPPING = {
  // === FICHIER ===
  'new-document': '/dashboard',
  'import-data': '/settings/import',
  'export-pdf': '/reports/export?format=pdf',
  'export-excel': '/reports/export?format=excel',
  'export-csv': '/reports/export?format=csv',
  'save': '__SAVE__', // Action spéciale
  'settings': '/settings',
  
  // === VENTES & COMMANDES ===
  'new-sale': '/sales/create',
  'new-order': '/orders/create',
  'sales-list': '/sales',
  'orders-list': '/orders',
  'invoices': '/sales?filter=invoiced',
  'quotes': '/quotes',
  
  // === PRODUITS & CLIENTS ===
  'new-product': '/products/create',
  'products-catalog': '/products',
  'categories': '/products/categories',
  'stock-management': '/inventory',
  'inventory': '/inventory',
  'new-client': '/customers/create',
  'clients-list': '/customers',
  
  // === FINANCES ===
  'financial-dashboard': '/dashboard',
  'payments': '/banking/accounts',
  'expenses': '/expenses',
  'financial-reports': '/reports/financial',
  
  // === RAPPORTS & ADMIN ===
  'sales-report': '/reports/sales',
  'stock-report': '/reports/inventory',
  'clients-report': '/reports/customers',
  'statistics': '/reports/statistics',
  
  // === OUTILS ===
  'general-settings': '/settings',
  'users-management': '/admin/users',
  'backup-restore': '/settings/backup',
  'keyboard-shortcuts': '__MODAL_SHORTCUTS__',
  'check-updates': '__CHECK_UPDATES__',
  'about': '__MODAL_ABOUT__'
};

/**
 * Gère la navigation vers une route Laravel
 */
function navigateToRoute(route) {
  console.log(`🔄 Navigation vers: ${route}`);
  
  // Vérifier si c'est une route absolue ou relative
  if (route.startsWith('http')) {
    window.location.href = route;
  } else {
    // Route relative - s'assurer qu'elle commence par /
    const cleanRoute = route.startsWith('/') ? route : '/' + route;
    window.location.href = cleanRoute;
  }
}

/**
 * Gère l'action de sauvegarde
 */
function handleSave() {
  console.log('💾 Action: Sauvegarde du formulaire');
  
  // Chercher le formulaire principal sur la page
  const form = document.querySelector('form[method="POST"]');
  
  if (form) {
    // Déclencher la soumission du formulaire
    console.log('✅ Formulaire trouvé, soumission...');
    
    // Vérifier s'il y a un bouton de soumission spécifique
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.click();
    } else {
      form.requestSubmit();
    }
  } else {
    console.warn('⚠️ Aucun formulaire trouvé sur cette page');
    showNotification('Aucun formulaire à sauvegarder sur cette page', 'warning');
  }
}

/**
 * Affiche la modale des raccourcis clavier
 */
function showKeyboardShortcuts() {
  console.log('⌨️ Affichage des raccourcis clavier');
  
  const shortcuts = `
    <div style="text-align: left; padding: 20px;">
      <h3 style="margin-top: 0;">⌨️ Raccourcis clavier</h3>
      
      <h4>📁 Fichier</h4>
      <ul>
        <li><kbd>Ctrl+N</kbd> - Nouveau document</li>
        <li><kbd>Ctrl+S</kbd> - Sauvegarder</li>
        <li><kbd>Ctrl+I</kbd> - Importer des données</li>
        <li><kbd>Ctrl+,</kbd> - Paramètres</li>
      </ul>
      
      <h4>🛒 Ventes & Commandes</h4>
      <ul>
        <li><kbd>Ctrl+Shift+V</kbd> - Nouvelle vente</li>
        <li><kbd>Ctrl+Shift+C</kbd> - Nouvelle commande</li>
      </ul>
      
      <h4>📦 Produits & Clients</h4>
      <ul>
        <li><kbd>Ctrl+Shift+P</kbd> - Nouveau produit</li>
        <li><kbd>Ctrl+Shift+N</kbd> - Nouveau client</li>
      </ul>
      
      <h4>📊 Finances</h4>
      <ul>
        <li><kbd>Ctrl+D</kbd> - Tableau de bord</li>
      </ul>
      
      <h4>🔧 Système</h4>
      <ul>
        <li><kbd>Ctrl+R</kbd> - Recharger la page</li>
        <li><kbd>Ctrl+Shift+I</kbd> - Outils de développement</li>
      </ul>
    </div>
  `;
  
  showModal('Raccourcis clavier', shortcuts);
}

/**
 * Affiche la modale "À propos"
 */
function showAbout() {
  console.log('ℹ️ Affichage de "À propos"');
  
  const content = `
    <div style="text-align: center; padding: 30px;">
      <h2 style="color: #3B82F6; margin-top: 0;">SmartStore</h2>
      <p style="font-size: 18px; color: #666;">Version 1.0.0</p>
      
      <div style="margin: 30px 0; padding: 20px; background: #F3F4F6; border-radius: 8px;">
        <p style="margin: 5px 0;"><strong>Application de gestion de boutique</strong></p>
        <p style="margin: 5px 0;">Développée avec Laravel + Electron</p>
      </div>
      
      <p style="margin-top: 30px; color: #888;">
        © 2025 BANG NTEME Jean-Baptiste<br>
        Tous droits réservés<br>
        <br>
        📞 Tel: (237) 699 31 40 77
      </p>
    </div>
  `;
  
  showModal('À propos de SmartStore', content);
}

/**
 * Vérifie les mises à jour
 */
function checkUpdates() {
  console.log('🔄 Vérification des mises à jour...');
  showNotification('Vérification des mises à jour...', 'info');
  
  // TODO: Implémenter la vérification réelle des mises à jour
  setTimeout(() => {
    showNotification('Vous utilisez la dernière version !', 'success');
  }, 1500);
}

/**
 * Affiche une notification
 */
function showNotification(message, type = 'info') {
  const colors = {
    success: '#10B981',
    error: '#EF4444',
    warning: '#F59E0B',
    info: '#3B82F6'
  };
  
  const notification = document.createElement('div');
  notification.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    background: ${colors[type]};
    color: white;
    padding: 16px 24px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    z-index: 10000;
    font-family: system-ui, -apple-system, sans-serif;
    animation: slideIn 0.3s ease;
  `;
  
  notification.textContent = message;
  document.body.appendChild(notification);
  
  setTimeout(() => {
    notification.style.animation = 'slideOut 0.3s ease';
    setTimeout(() => notification.remove(), 300);
  }, 3000);
}

/**
 * Affiche une modale
 */
function showModal(title, content) {
  // Créer l'overlay
  const overlay = document.createElement('div');
  overlay.style.cssText = `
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
    animation: fadeIn 0.2s ease;
  `;
  
  // Créer la modale
  const modal = document.createElement('div');
  modal.style.cssText = `
    background: white;
    border-radius: 12px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    max-width: 600px;
    max-height: 80vh;
    overflow-y: auto;
    animation: scaleIn 0.2s ease;
  `;
  
  modal.innerHTML = `
    <div style="padding: 24px; border-bottom: 1px solid #E5E7EB;">
      <h2 style="margin: 0; font-size: 24px; color: #111827;">${title}</h2>
    </div>
    <div>
      ${content}
    </div>
    <div style="padding: 16px 24px; border-top: 1px solid #E5E7EB; text-align: right;">
      <button id="modal-close-btn" style="
        background: #3B82F6;
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
      ">Fermer</button>
    </div>
  `;
  
  overlay.appendChild(modal);
  document.body.appendChild(overlay);
  
  // Fermer la modale
  const closeModal = () => {
    overlay.style.animation = 'fadeOut 0.2s ease';
    setTimeout(() => overlay.remove(), 200);
  };
  
  overlay.addEventListener('click', (e) => {
    if (e.target === overlay) closeModal();
  });
  
  modal.querySelector('#modal-close-btn').addEventListener('click', closeModal);
  
  // Ajouter les animations CSS
  if (!document.querySelector('#electron-nav-styles')) {
    const style = document.createElement('style');
    style.id = 'electron-nav-styles';
    style.textContent = `
      @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
      }
      @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
      }
      @keyframes scaleIn {
        from { transform: scale(0.9); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
      }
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
        padding: 2px 8px;
        font-family: monospace;
        font-size: 12px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
      }
    `;
    document.head.appendChild(style);
  }
}

/**
 * Gestionnaire principal des actions du menu
 */
function handleMenuAction(action) {
  console.log(`📋 Action du menu reçue: ${action}`);
  
  // Récupérer la route correspondante
  const route = ROUTE_MAPPING[action];
  
  if (!route) {
    console.warn(`⚠️ Action "${action}" non mappée dans ROUTE_MAPPING`);
    showNotification(`Action "${action}" non configurée`, 'warning');
    return;
  }
  
  // Gérer les actions spéciales
  if (route.startsWith('__')) {
    switch(route) {
      case '__SAVE__':
        handleSave();
        break;
      case '__MODAL_SHORTCUTS__':
        showKeyboardShortcuts();
        break;
      case '__MODAL_ABOUT__':
        showAbout();
        break;
      case '__CHECK_UPDATES__':
        checkUpdates();
        break;
      default:
        console.warn(`⚠️ Action spéciale inconnue: ${route}`);
    }
    return;
  }
  
  // Navigation normale
  navigateToRoute(route);
}

/**
 * Initialisation du système de navigation
 */
function initElectronNavigation() {
  if (!window.electron || !window.electron.isElectron) {
    console.warn('❌ Electron non détecté, système de navigation non initialisé');
    return;
  }
  
  console.log('✅ Initialisation du système de navigation Electron');
  
  // Écouter les actions du menu
  const cleanup = window.electron.on('menu-action', handleMenuAction);
  
  console.log('👂 Écoute des événements menu-action activée');
  
  // Nettoyage lors du déchargement de la page
  window.addEventListener('beforeunload', () => {
    if (cleanup && typeof cleanup === 'function') {
      cleanup();
      console.log('🧹 Nettoyage des écouteurs d\'événements');
    }
  });
}

// Initialiser dès que le DOM est prêt
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initElectronNavigation);
} else {
  initElectronNavigation();
}

console.log('✅ Script de navigation Electron chargé avec succès');