/**
 * Preload pour SmartStore - Version Corrigée avec Mise à Jour Menu
 * @author BANG NTEME Jean-Baptiste
 * @version 2.0.0
 */

const { contextBridge, ipcRenderer } = require('electron');

/**
 * Le script de préchargement (preload) est une passerelle sécurisée entre le
 * processus de rendu (votre application web Laravel) et le processus principal
 * d'Electron (qui a accès aux API Node.js comme le système de fichiers).
 */

// Expose les API Electron au contexte web de manière sécurisée
contextBridge.exposeInMainWorld('electron', {
  // Pour écouter les événements du menu
  on: (channel, callback) => {
    const validChannels = ['menu-action'];
    
    if (validChannels.includes(channel)) {
      const subscription = (event, ...args) => callback(...args);
      ipcRenderer.on(channel, subscription);
      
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

  // ✅ NOUVEAU : Pour mettre à jour le menu avec les permissions utilisateur
  updateMenuPermissions: (permissions, roles) => {
    console.log('📤 Envoi des permissions au processus principal:', {
      permissionsCount: permissions.length,
      rolesCount: roles.length
    });
    
    ipcRenderer.send('update-menu-permissions', {
      permissions: permissions || [],
      roles: roles || []
    });
  },

  // Fonction de rafraîchissement (déclenche une mise à jour depuis Laravel)
  refreshMenu: () => {
    console.log('🔄 Demande de rafraîchissement du menu');
    return ipcRenderer.invoke('refresh-menu');
  },

  // Informations sur l'environnement
  platform: process.platform,
  isElectron: true
});

// Log de démarrage
console.log('✅ Preload script chargé pour SmartStore v2.0');
console.log('📡 API Electron disponible dans window.electron');
console.log('🔧 Fonctions disponibles: on, send, invoke, updateMenuPermissions, refreshMenu');