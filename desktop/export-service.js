/**
 * Export Service - SmartStore (Electron)
 * Gère les exports Excel depuis le menu Electron
 * @version 1.0.0
 */

(function() {
  'use strict';

  console.log('✅ Export Service initialisé');

  /**
   * Configuration des exports disponibles
   */
  const EXPORT_TYPES = {
    'sales': 'Ventes',
    'customers': 'Clients',
    'products': 'Produits',
    'inventory': 'Inventaire',
    'expenses': 'Dépenses',
    'orders': 'Commandes',
    'quotes': 'Devis',
    'receivables': 'Créances',
  };

  /**
   * Récupère la liste des exports disponibles
   */
  async function fetchAvailableExports() {
    try {
      console.log('📥 Récupération des exports disponibles...');
      
      const response = await fetch('/api/v1/exports', {
        method: 'GET',
        credentials: 'include',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': getCsrfToken()
        }
      });

      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }

      const data = await response.json();
      console.log('✅ Exports disponibles:', data.exports.length);
      
      return data.exports || [];

    } catch (error) {
      console.error('❌ Erreur récupération exports:', error);
      showError('Impossible de récupérer la liste des exports');
      return [];
    }
  }

  /**
   * Lance un export Excel
   * @param {string} exportType - Type d'export (sales, customers, etc.)
   * @param {object} filters - Filtres optionnels
   */
  async function performExport(exportType, filters = {}) {
    try {
      console.log(`📊 Lancement export: ${exportType}`, filters);

      // Afficher un indicateur de chargement
      showLoading(`Export ${EXPORT_TYPES[exportType] || exportType} en cours...`);

      // Construire l'URL avec les paramètres
      let url = `/api/v1/exports/${exportType}`;
      
      if (Object.keys(filters).length > 0) {
        const params = new URLSearchParams();
        Object.entries(filters).forEach(([key, value]) => {
          if (value !== null && value !== undefined && value !== '') {
            params.append(key, value);
          }
        });
        if (params.toString()) {
          url += '?' + params.toString();
        }
      }

      // Télécharger le fichier
      const response = await fetch(url, {
        method: 'GET',
        credentials: 'include',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': getCsrfToken()
        }
      });

      if (!response.ok) {
        if (response.status === 403) {
          throw new Error('Accès refusé. Vous n\'avez pas les permissions nécessaires.');
        }
        if (response.status === 404) {
          throw new Error('Type d\'export introuvable.');
        }
        const errorData = await response.json().catch(() => ({}));
        throw new Error(errorData.message || `Erreur HTTP ${response.status}`);
      }

      // Récupérer le nom du fichier depuis les headers
      const contentDisposition = response.headers.get('content-disposition');
      let filename = `export_${exportType}_${Date.now()}.xlsx`;
      
      if (contentDisposition) {
        const match = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
        if (match && match[1]) {
          filename = match[1].replace(/['"]/g, '');
        }
      }

      // Télécharger le blob
      const blob = await response.blob();
      downloadFile(blob, filename);

      hideLoading();
      showSuccess(`Export ${EXPORT_TYPES[exportType]} réussi !`);
      console.log(`✅ Export complété: ${filename}`);
      
      return { success: true, filename };

    } catch (error) {
      hideLoading();
      console.error(`❌ Erreur export ${exportType}:`, error);
      showError(`Erreur lors de l'export: ${error.message}`);
      return { success: false, error: error.message };
    }
  }

  /**
   * Lance un export avec filtres (ouvre une modal)
   */
  async function exportWithFilters(exportType) {
    console.log(`🎯 Export avec filtres: ${exportType}`);

    // Déterminer les filtres disponibles selon le type
    const filterModal = createFilterModal(exportType);
    
    // Afficher la modal et attendre la validation
    const filters = await showFilterModal(filterModal);
    
    if (filters === null) {
      console.log('Export annulé par l\'utilisateur');
      return;
    }

    return performExport(exportType, filters);
  }

  /**
   * Crée une modal de filtres pour un type d'export
   */
  function createFilterModal(exportType) {
    const modal = document.createElement('div');
    modal.className = 'export-filter-modal';
    modal.innerHTML = `
      <div class="modal-overlay"></div>
      <div class="modal-content">
        <div class="modal-header">
          <h3>Filtres d'export - ${EXPORT_TYPES[exportType]}</h3>
          <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="start_date">Date de début</label>
            <input type="date" id="start_date" name="start_date" class="form-control">
          </div>
          <div class="form-group">
            <label for="end_date">Date de fin</label>
            <input type="date" id="end_date" name="end_date" class="form-control">
          </div>
          ${getTypeSpecificFilters(exportType)}
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary modal-cancel">Annuler</button>
          <button class="btn btn-primary modal-submit">Exporter</button>
        </div>
      </div>
    `;

    return modal;
  }

  /**
   * Retourne les filtres spécifiques selon le type d'export
   */
  function getTypeSpecificFilters(exportType) {
    switch(exportType) {
      case 'sales':
      case 'orders':
        return `
          <div class="form-group">
            <label for="status">Statut</label>
            <select id="status" name="status" class="form-control">
              <option value="">Tous</option>
              <option value="pending">En attente</option>
              <option value="completed">Complété</option>
              <option value="cancelled">Annulé</option>
            </select>
          </div>
        `;
      case 'expenses':
        return `
          <div class="form-group">
            <label for="category_id">Catégorie</label>
            <select id="category_id" name="category_id" class="form-control">
              <option value="">Toutes</option>
              <!-- Les options seront chargées dynamiquement -->
            </select>
          </div>
        `;
      default:
        return '';
    }
  }

  /**
   * Affiche la modal de filtres et retourne les valeurs
   */
  function showFilterModal(modal) {
    return new Promise((resolve) => {
      document.body.appendChild(modal);
      
      // Gérer la fermeture
      const close = () => {
        modal.remove();
        resolve(null);
      };

      modal.querySelector('.modal-close').addEventListener('click', close);
      modal.querySelector('.modal-cancel').addEventListener('click', close);
      modal.querySelector('.modal-overlay').addEventListener('click', close);

      // Gérer la soumission
      modal.querySelector('.modal-submit').addEventListener('click', () => {
        const filters = {};
        modal.querySelectorAll('input, select').forEach(input => {
          if (input.value) {
            filters[input.name] = input.value;
          }
        });
        modal.remove();
        resolve(filters);
      });
    });
  }

  /**
   * Télécharge un fichier Blob
   */
  function downloadFile(blob, filename) {
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    window.URL.revokeObjectURL(url);
  }

  /**
   * Récupère le token CSRF
   */
  function getCsrfToken() {
    const token = document.querySelector('meta[name="csrf-token"]');
    return token ? token.getAttribute('content') : '';
  }

  /**
   * Affiche un indicateur de chargement
   */
  function showLoading(message) {
    let loader = document.getElementById('export-loader');
    if (!loader) {
      loader = document.createElement('div');
      loader.id = 'export-loader';
      loader.className = 'export-loader';
      loader.innerHTML = `
        <div class="loader-overlay"></div>
        <div class="loader-content">
          <div class="spinner"></div>
          <p class="loader-message">${message}</p>
        </div>
      `;
      document.body.appendChild(loader);
    } else {
      loader.querySelector('.loader-message').textContent = message;
      loader.style.display = 'flex';
    }
  }

  /**
   * Cache l'indicateur de chargement
   */
  function hideLoading() {
    const loader = document.getElementById('export-loader');
    if (loader) {
      loader.style.display = 'none';
    }
  }

  /**
   * Affiche une notification d'erreur
   */
  function showError(message) {
    if (window.showNotification) {
      window.showNotification('error', message);
    } else if (window.toast) {
      window.toast.error(message);
    } else {
      alert('❌ ' + message);
    }
  }

  /**
   * Affiche une notification de succès
   */
  function showSuccess(message) {
    if (window.showNotification) {
      window.showNotification('success', message);
    } else if (window.toast) {
      window.toast.success(message);
    } else {
      console.log('✅ ' + message);
    }
  }

  /**
   * Gère les actions d'export depuis le menu
   */
  function handleExportAction(action) {
    const exportMap = {
      // Exports rapides (sans filtres)
      'export-sales-excel': () => performExport('sales'),
      'export-customers-excel': () => performExport('customers'),
      'export-products-excel': () => performExport('products'),
      'export-inventory-excel': () => performExport('inventory'),
      'export-expenses-excel': () => performExport('expenses'),
      'export-orders-excel': () => performExport('orders'),
      'export-quotes-excel': () => performExport('quotes'),
      'export-receivables-excel': () => performExport('receivables'),

      // Exports avec filtres
      'export-sales-filtered': () => exportWithFilters('sales'),
      'export-expenses-filtered': () => exportWithFilters('expenses'),
      'export-orders-filtered': () => exportWithFilters('orders'),
    };

    if (exportMap[action]) {
      exportMap[action]();
    } else {
      console.warn(`⚠️ Action d'export non reconnue: ${action}`);
    }
  }

  /**
   * Écouter les messages du menu Electron
   */
  function listenForExportActions() {
    if (window.electron && window.electron.on) {
      window.electron.on('menu-action', (action) => {
        // Si c'est une action d'export
        if (action.startsWith('export-')) {
          handleExportAction(action);
        }
      });
      console.log('✅ Écoute des actions d\'export activée');
    } else {
      console.warn('⚠️ window.electron non disponible');
    }
  }

  /**
   * Initialisation au chargement de la page
   */
  function init() {
    if (!window.electron || !window.electron.isElectron) {
      console.log('ℹ️ Non exécuté dans Electron, service d\'export en mode web');
      // On peut quand même utiliser le service en mode web
    }

    console.log('🚀 Initialisation du service d\'export');
    
    // Écouter les actions du menu
    listenForExportActions();

    // Charger les exports disponibles
    fetchAvailableExports().then(exports => {
      console.log(`📋 ${exports.length} exports disponibles`);
    });

    // Ajouter les styles CSS
    injectStyles();
  }

  /**
   * Injecte les styles CSS pour les modals et loader
   */
  function injectStyles() {
    if (document.getElementById('export-service-styles')) return;

    const style = document.createElement('style');
    style.id = 'export-service-styles';
    style.textContent = `
      .export-filter-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
      }
      .modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
      }
      .modal-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        border-radius: 8px;
        min-width: 400px;
        max-width: 600px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
      }
      .modal-header {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
      .modal-header h3 {
        margin: 0;
        font-size: 1.25rem;
      }
      .modal-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #6b7280;
      }
      .modal-body {
        padding: 20px;
      }
      .form-group {
        margin-bottom: 15px;
      }
      .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
      }
      .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 4px;
      }
      .modal-footer {
        padding: 20px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
      }
      .btn {
        padding: 8px 16px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: 500;
      }
      .btn-primary {
        background: #3b82f6;
        color: white;
      }
      .btn-secondary {
        background: #e5e7eb;
        color: #374151;
      }
      .export-loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10000;
      }
      .loader-content {
        background: white;
        padding: 30px;
        border-radius: 8px;
        text-align: center;
      }
      .spinner {
        border: 4px solid #f3f4f6;
        border-top: 4px solid #3b82f6;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
        margin: 0 auto 15px;
      }
      @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
      }
      .loader-message {
        margin: 0;
        color: #374151;
      }
    `;
    document.head.appendChild(style);
  }

  // Initialiser quand le DOM est prêt
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  // API publique
  window.SmartStoreExports = {
    export: performExport,
    exportWithFilters: exportWithFilters,
    list: fetchAvailableExports,
    download: downloadFile,
    version: '1.0.0'
  };

})();