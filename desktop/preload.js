/**
 * Preload pour SmartStore - Version Corrigée
 * @author BANG NTEME Jean-Baptiste
 * @version 1.1.0
 */

const { contextBridge, ipcRenderer } = require('electron');

/**
 * Le script de préchargement (preload) est une passerelle sécurisée entre le
 * processus de rendu (votre application web Laravel) et le processus principal
 * d'Electron (qui a accès aux API Node.js comme le système de fichiers).
 *
 * `contextBridge` expose de manière sécurisée des API spécifiques au processus de rendu,
 * sans exposer l'ensemble de l'objet `ipcRenderer` ou d'autres API Node.js.
 */

// Expose les API Electron au contexte web de manière sécurisée
contextBridge.exposeInMainWorld('electron', {
  // Pour écouter les événements du menu
  on: (channel, callback) => {
    // Liste des canaux autorisés
    const validChannels = ['menu-action'];
    
    if (validChannels.includes(channel)) {
      // Wrapper pour ne pas exposer l'objet event complet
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
    const validChannels = ['show-dialog', 'save-file', 'read-file'];
    if (validChannels.includes(channel)) {
      return ipcRenderer.invoke(channel, ...args);
    }
  },

  // Informations sur l'environnement
  platform: process.platform,
  isElectron: true,

  refreshMenu: () => ipcRenderer.invoke('refresh-menu'),
});

// Log de démarrage
console.log('✅ Preload script chargé pour SmartStore');
console.log('📡 API Electron disponible dans window.electron');