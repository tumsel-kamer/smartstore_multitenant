/**
 * Preload pour SmartStore - Version Corrigée
 * @version 3.0.0
 * 
 * CORRECTIONS :
 * - Format unifié pour updateMenuPermissions
 * - Support des deux formats (2 params ou objet)
 * - Meilleur logging
 */

const { contextBridge, ipcRenderer } = require('electron');

contextBridge.exposeInMainWorld('electron', {
  // Pour écouter les événements du menu
  on: (channel, callback) => {
    const validChannels = ['menu-action', 'trigger-menu-sync'];
    
    if (validChannels.includes(channel)) {
      const subscription = (event, ...args) => callback(...args);
      ipcRenderer.on(channel, subscription);
      
      // Retourner une fonction de nettoyage
      return () => {
        ipcRenderer.removeListener(channel, subscription);
      };
    }
  },

  // Pour envoyer des messages au processus principal
  send: (channel, data) => {
    const validChannels = ['log-message'];
    if (validChannels.includes(channel)) {
      ipcRenderer.send(channel, data);
    }
  },

  // Pour invoquer des actions et attendre une réponse
  invoke: (channel, ...args) => {
    const validChannels = ['show-dialog', 'save-file', 'read-file', 'refresh-menu'];
    if (validChannels.includes(channel)) {
      return ipcRenderer.invoke(channel, ...args);
    }
  },

  // ✅ CORRECTION : Fonction updateMenuPermissions qui gère les deux formats
  updateMenuPermissions: (permissionsOrObject, roles) => {
    console.log('📤 [Preload] updateMenuPermissions appelé');
    console.log(`   Type arg1: ${typeof permissionsOrObject}, Type arg2: ${typeof roles}`);
    
    // Format 1 : Deux paramètres séparés (permissions, roles)
    if (Array.isArray(permissionsOrObject) && (Array.isArray(roles) || roles === undefined)) {
      console.log(`   Format : 2 paramètres (${permissionsOrObject.length} permissions, ${(roles || []).length} rôles)`);
      ipcRenderer.send('update-menu-permissions', permissionsOrObject, roles || []);
    }
    // Format 2 : Un objet {permissions, roles}
    else if (permissionsOrObject && typeof permissionsOrObject === 'object' && !Array.isArray(permissionsOrObject)) {
      console.log(`   Format : Objet structuré`);
      ipcRenderer.send('update-menu-permissions', permissionsOrObject);
    }
    // Ancien format : Tableau simple (rétrocompatibilité)
    else if (Array.isArray(permissionsOrObject) && roles === undefined) {
      console.log(`   Format : Tableau simple (ancien format)`);
      ipcRenderer.send('update-menu-permissions', permissionsOrObject, []);
    }
    else {
      console.error('❌ [Preload] Format invalide pour updateMenuPermissions');
      console.error('   Arg1:', permissionsOrObject);
      console.error('   Arg2:', roles);
    }
  },

  // Fonction de rafraîchissement
  refreshMenu: () => {
    console.log('🔄 [Preload] Demande de rafraîchissement du menu');
    return ipcRenderer.invoke('refresh-menu');
  },

  // Informations sur l'environnement
  platform: process.platform,
  isElectron: true,
  version: '3.0.0'
});

// Log de démarrage
console.log('✅ Preload script chargé pour SmartStore v3.0');
console.log('📡 API Electron disponible dans window.electron');
console.log('🔧 Fonctions disponibles:');
console.log('   - on(channel, callback)');
console.log('   - send(channel, data)');
console.log('   - invoke(channel, ...args)');
console.log('   - updateMenuPermissions(permissions, roles)');
console.log('   - refreshMenu()');
console.log('📋 Channels valides:');
console.log('   - Écoute: menu-action, trigger-menu-sync');
console.log('   - Envoi: log-message');
console.log('   - Invoke: show-dialog, save-file, read-file, refresh-menu');