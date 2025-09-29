const { contextBridge, ipcRenderer } = require('electron');

/**
 * Le script de préchargement (preload) est une passerelle sécurisée entre le
 * processus de rendu (votre application web Laravel) et le processus principal
 * d'Electron (qui a accès aux API Node.js comme le système de fichiers).
 *
 * `contextBridge` expose de manière sécurisée des API spécifiques au processus de rendu,
 * sans exposer l'ensemble de l'objet `ipcRenderer` ou d'autres API Node.js.
 */
contextBridge.exposeInMainWorld('electron', {
  // Expose une fonction pour invoquer des actions dans le processus principal
  // et attendre une réponse. C'est idéal pour les opérations comme la sauvegarde/restauration.
  invoke: (channel, ...args) => ipcRenderer.invoke(channel, ...args),

  // Expose une fonction pour écouter les événements envoyés par le processus principal
  // (par exemple, un clic sur un élément de menu).
  on: (channel, callback) => {
    const newCallback = (_, ...args) => callback(...args);
    ipcRenderer.on(channel, newCallback);
    // Retourne une fonction pour se désabonner de l'événement
    return () => ipcRenderer.removeListener(channel, newCallback);
  }
});