/**
 * Export Handler - SmartStore
 * Gère TOUS les exports (Excel + PDF) de manière unifiée
 * @version 1.0.0
 */

(function() {
  'use strict';

  console.log('✅ Export Handler initialisé');

  const API_BASE = '/api/v1/exports';

  /**
   * Télécharge un fichier depuis l'API
   */
  async function downloadExport(type, format = 'xlsx', filters = {}) {
    try {
      console.log(`📊 Export ${type} (${format})`, filters);
      showLoading(`Export ${type} en cours...`);

      // Construire l'URL
      let url = `${API_BASE}/${type}`;
      const params = new URLSearchParams({ format, ...filters });
      if (params.toString()) url += '?' + params.toString();

      // Télécharger avec timeout
      const controller = new AbortController();
      const timeoutId = setTimeout(() => controller.abort(), 25000); // 25s timeout

      const response = await fetch(url, {
        credentials: 'include',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': getCsrfToken()
        },
        signal: controller.signal
      });

      clearTimeout(timeoutId);

      if (!response.ok) {
        const error = await response.json().catch(() => ({}));
        throw new Error(error.message || `HTTP ${response.status}`);
      }

      const blob = await response.blob();
      const filename = getFilenameFromResponse(response, type, format);
      downloadBlob(blob, filename);

      hideLoading();
      showSuccess(`Export ${type} réussi !`);
      console.log(`✅ Fichier téléchargé: ${filename}`);

    } catch (error) {
      hideLoading(); // ✅ CRITIQUE : Toujours fermer le loader
      console.error('❌ Erreur export:', error);
      
      if (error.name === 'AbortError') {
        showError('Délai d\'attente dépassé. Réessayez plus tard.');
      } else {
        showError(`Erreur lors de l'export: ${error.message}`);
      }
    }
  }

  /**
   * Gère les actions d'export depuis le menu Electron
   */
  function handleExportAction(action) {
    console.log(`🎬 Action export: ${action}`);

    const mapping = {
      // Excel
      'export-sales-excel': () => downloadExport('sales', 'xlsx'),
      'export-customers-excel': () => downloadExport('customers', 'xlsx'),
      'export-products-excel': () => downloadExport('products', 'xlsx'),
      'export-inventory-excel': () => downloadExport('inventory', 'xlsx'),
      'export-expenses-excel': () => downloadExport('expenses', 'xlsx'),
      'export-orders-excel': () => downloadExport('orders', 'xlsx'),
      'export-quotes-excel': () => downloadExport('quotes', 'xlsx'),
      'export-receivables-excel': () => downloadExport('receivables', 'xlsx'),

      // PDF
      'export-reports-pdf': () => window.open('/reports/export/pdf', '_blank'),
      'export-sales-pdf': () => window.open('/reports/sales/pdf', '_blank'),
    };

    if (mapping[action]) {
      mapping[action]();
    } else {
      console.warn(`⚠️ Action non reconnue: ${action}`);
    }
  }

  /**
   * Récupère le token CSRF
   */
  function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.content : '';
  }

  /**
   * Extrait le nom du fichier depuis la réponse HTTP
   */
  function getFilenameFromResponse(response, type, format) {
    const header = response.headers.get('content-disposition');
    if (header) {
      const match = header.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
      if (match && match[1]) {
        return match[1].replace(/['"]/g, '');
      }
    }
    return `export_${type}_${Date.now()}.${format}`;
  }

  /**
   * Télécharge un blob comme fichier
   */
  function downloadBlob(blob, filename) {
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
  }

  /**
   * Affiche un indicateur de chargement
   */
  function showLoading(message) {
    // Supprimer l'ancien loader s'il existe
    hideLoading();
    
    const loader = document.createElement('div');
    loader.id = 'export-loader';
    loader.innerHTML = `
      <div class="loader-overlay" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);display:flex;justify-content:center;align-items:center;z-index:99999;">
        <div style="background:white;padding:30px;border-radius:8px;text-align:center;box-shadow:0 4px 20px rgba(0,0,0,0.3);min-width:250px;">
          <div style="width:50px;height:50px;border:5px solid #f3f3f3;border-top:5px solid #3b82f6;border-radius:50%;animation:spin 1s linear infinite;margin:0 auto 15px;"></div>
          <p style="margin:0;color:#374151;font-size:16px;font-weight:500;">${message}</p>
          <button onclick="window.SmartStoreExports.cancelExport()" style="margin-top:15px;padding:8px 16px;background:#ef4444;color:white;border:none;border-radius:4px;cursor:pointer;font-size:14px;">Annuler</button>
        </div>
      </div>
    `;
    document.body.appendChild(loader);
    
    // Ajouter l'animation CSS si pas déjà présente
    if (!document.getElementById('loader-styles')) {
      const style = document.createElement('style');
      style.id = 'loader-styles';
      style.textContent = '@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }';
      document.head.appendChild(style);
    }

    // Fermer automatiquement après 30 secondes (sécurité)
    setTimeout(() => {
      hideLoading();
      console.warn('⚠️ Loader fermé automatiquement après 30s');
    }, 30000);
  }

  /**
   * Cache l'indicateur de chargement
   */
  function hideLoading() {
    const loader = document.getElementById('export-loader');
    if (loader) {
      loader.remove(); // ✅ IMPORTANT : remove() au lieu de style.display
    }
  }

  /**
   * Annule l'export en cours
   */
  function cancelExport() {
    console.log('❌ Export annulé par l\'utilisateur');
    hideLoading();
  }

  /**
   * Affiche une notification de succès
   */
  function showSuccess(msg) {
    if (window.showNotification) {
      window.showNotification('success', msg);
    } else if (window.toast) {
      window.toast.success(msg);
    } else {
      console.log('✅', msg);
    }
  }

  /**
   * Affiche une notification d'erreur
   */
  function showError(msg) {
    if (window.showNotification) {
      window.showNotification('error', msg);
    } else if (window.toast) {
      window.toast.error(msg);
    } else {
      alert('❌ ' + msg);
    }
  }

  /**
   * Écouter les événements du menu Electron
   */
  function listenForElectronMenuActions() {
    if (window.electron && window.electron.on) {
      window.electron.on('menu-action', (action) => {
        // Filtrer seulement les actions d'export
        if (action.startsWith('export-')) {
          handleExportAction(action);
        }
      });
      console.log('📡 Écoute des actions d\'export Electron activée');
    } else {
      console.log('ℹ️ Mode web uniquement (pas Electron)');
    }
  }

  /**
   * Initialisation
   */
  function init() {
    console.log('🚀 Initialisation Export Handler');
    listenForElectronMenuActions();
  }

  // Init au chargement du DOM
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  // API publique
  window.SmartStoreExports = {
    download: downloadExport,
    handle: handleExportAction,
    cancelExport: cancelExport,
    version: '1.0.0'
  };

  console.log('📦 Export Handler prêt');

})();