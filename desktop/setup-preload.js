const { contextBridge, ipcRenderer } = require('electron');

contextBridge.exposeInMainWorld('electronAPI', {
  /**
   * Envoie les secrets au processus principal pour un stockage sécurisé.
   * @param {object} secrets - L'objet contenant les secrets à sauvegarder.
   * @returns {Promise<{success: boolean, error?: string}>}
   */
  saveSecrets: (secrets) => ipcRenderer.invoke('save-secrets', secrets), // Ajout
  getStoreConfig: () => ipcRenderer.invoke('get-store-config') // Ajout
});
