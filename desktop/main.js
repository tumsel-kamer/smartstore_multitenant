const { app, BrowserWindow, dialog } = require('electron');
const path = require('path');
const fs = require('fs');
const { exec } = require('child_process');

// ===== VARIABLES GLOBALES (DÉCLARÉES EN PREMIER) =====
let mainWindow = null;
let phpServer = null;

// ===== GESTION DES ERREURS GLOBALES =====
process.on('uncaughtException', (error) => {
  console.error('Uncaught Exception:', error);
  try {
    dialog.showErrorBox('Erreur fatale', `Une erreur inattendue s'est produite:\n${error.message}\n\nStack: ${error.stack}`);
  } catch (e) {
    console.error('Impossible d\'afficher la boîte de dialogue d\'erreur:', e);
  }
  app.quit();
});

process.on('unhandledRejection', (reason, promise) => {
  console.error('Unhandled Rejection at:', promise, 'reason:', reason);
  try {
    dialog.showErrorBox('Erreur fatale', `Promesse rejetée:\n${reason}`);
  } catch (e) {
    console.error('Impossible d\'afficher la boîte de dialogue d\'erreur:', e);
  }
  app.quit();
});

// ===== CONFIGURATION DES CHEMINS =====
const isDev = !app.isPackaged;

// Dossier racine de l'application portable
let portableDir;
if (isDev) {
  portableDir = path.join(__dirname, '..');
} else {
  portableDir = path.dirname(app.getPath('exe'));
}

// Chemins vers les ressources
let laravelPath, phpPath;
if (isDev) {
  laravelPath = path.join(portableDir);
  phpPath = path.join(portableDir, 'php-portable', 'php.exe');
} else {
  laravelPath = path.join(process.resourcesPath, 'smartstore');
  phpPath = path.join(process.resourcesPath, 'php', 'php.exe');
}

// Fichier de log
const debugLogPath = path.join(portableDir, 'debug.log');

// ===== FONCTION DE LOG SÉCURISÉE =====
function debugLog(message, isError = false) {
  const timestamp = new Date().toISOString();
  const logMessage = `[${timestamp}] ${isError ? 'ERROR: ' : ''}${message}\n`;
  
  try {
    const logDir = path.dirname(debugLogPath);
    if (!fs.existsSync(logDir)) {
      fs.mkdirSync(logDir, { recursive: true });
    }
    
    fs.appendFileSync(debugLogPath, logMessage);
    console.log(logMessage);
  } catch (err) {
    console.error('Erreur écriture log:', err);
    try {
      const tempLog = path.join(app.getPath('temp'), 'smartstore-debug.log');
      fs.appendFileSync(tempLog, logMessage);
      fs.appendFileSync(tempLog, `[ERREUR LOG PRINCIPAL]: ${err.message}\n`);
    } catch (e) {
      console.error('Impossible de créer un log:', e);
    }
  }
}

// ===== LOG DE DÉMARRAGE =====
try {
  debugLog('=== DÉMARRAGE APPLICATION ===');
  debugLog(`Mode: ${isDev ? 'DÉVELOPPEMENT' : 'PRODUCTION'}`);
  debugLog(`Node version: ${process.version}`);
  debugLog(`Electron version: ${process.versions.electron}`);
  debugLog(`Platform: ${process.platform}`);
  debugLog(`Arch: ${process.arch}`);
  debugLog(`app.isPackaged: ${app.isPackaged}`);
  debugLog(`portableDir: ${portableDir}`);
  debugLog(`laravelPath: ${laravelPath}`);
  debugLog(`phpPath: ${phpPath}`);
  debugLog(`process.resourcesPath: ${process.resourcesPath}`);
  debugLog(`__dirname: ${__dirname}`);
  debugLog(`app.getAppPath(): ${app.getAppPath()}`);
  debugLog(`app.getPath('exe'): ${app.getPath('exe')}`);
  debugLog(`debugLogPath: ${debugLogPath}`);
  
  debugLog(`\n=== VÉRIFICATION DES FICHIERS ===`);
  debugLog(`laravelPath existe: ${fs.existsSync(laravelPath)}`);
  debugLog(`phpPath existe: ${fs.existsSync(phpPath)}`);
  
  if (fs.existsSync(laravelPath)) {
    const laravelContents = fs.readdirSync(laravelPath);
    debugLog(`Contenu de laravelPath (${laravelContents.length} items): ${laravelContents.slice(0, 10).join(', ')}...`);
  } else {
    debugLog(`ERREUR: laravelPath n'existe pas!`, true);
  }
  
  if (fs.existsSync(path.dirname(phpPath))) {
    const phpDir = path.dirname(phpPath);
    const phpContents = fs.readdirSync(phpDir);
    debugLog(`Contenu du dossier PHP: ${phpContents.join(', ')}`);
  } else {
    debugLog(`ERREUR: Le dossier PHP n'existe pas!`, true);
  }
  
} catch (err) {
  console.error('Erreur lors du log de démarrage:', err);
}

// ===== FONCTION CHECK FIRST RUN =====
async function checkFirstRun() {
  debugLog('\n=== CHECK FIRST RUN ===');
  
  try {
    // Créer les dossiers Laravel nécessaires
    const requiredDirs = [
      path.join(laravelPath, 'storage'),
      path.join(laravelPath, 'storage', 'framework'),
      path.join(laravelPath, 'storage', 'framework', 'cache'),
      path.join(laravelPath, 'storage', 'framework', 'cache', 'data'),
      path.join(laravelPath, 'storage', 'framework', 'sessions'),
      path.join(laravelPath, 'storage', 'framework', 'views'),
      path.join(laravelPath, 'storage', 'logs'),
      path.join(laravelPath, 'storage', 'app'),
      path.join(laravelPath, 'storage', 'app', 'public'),
      path.join(laravelPath, 'storage', 'app', 'backups'),
      path.join(laravelPath, 'bootstrap', 'cache')
    ];

    debugLog('Création des dossiers Laravel nécessaires...');
    requiredDirs.forEach(dir => {
      if (!fs.existsSync(dir)) {
        try {
          fs.mkdirSync(dir, { recursive: true });
          debugLog(`Dossier créé: ${dir}`);
        } catch (err) {
          debugLog(`ERREUR création dossier ${dir}: ${err.message}`, true);
        }
      }
    });
    
    const envFile = path.join(laravelPath, '.env');
    debugLog(`Vérification .env: ${envFile}`);
    
    if (fs.existsSync(envFile)) {
      debugLog('.env existe, pas de première installation nécessaire');
      return;
    }

    debugLog('.env n\'existe pas, première installation nécessaire');

    const result = dialog.showMessageBoxSync(null, {
      type: 'info',
      title: 'Première configuration',
      message: 'L\'application va maintenant être configurée pour son premier lancement. Cela peut prendre quelques instants.',
      buttons: ['OK', 'Annuler']
    });
    
    if (result === 1) {
      debugLog('Installation annulée par l\'utilisateur');
      app.quit();
      return;
    }
    
    const artisanPath = path.join(laravelPath, 'artisan');
    
    debugLog(`phpPath: ${phpPath}`);
    debugLog(`artisanPath: ${artisanPath}`);
    debugLog(`PHP existe: ${fs.existsSync(phpPath)}`);
    debugLog(`Artisan existe: ${fs.existsSync(artisanPath)}`);
    
    if (!fs.existsSync(phpPath)) {
      const errorMsg = `Le fichier PHP est introuvable.\n\nChemin attendu: ${phpPath}\n\nDossier parent existe: ${fs.existsSync(path.dirname(phpPath))}\n\nVoir debug.log à:\n${debugLogPath}`;
      debugLog(`ERREUR: ${errorMsg}`, true);
      dialog.showErrorBox('Erreur d\'installation', errorMsg);
      app.quit();
      return;
    }
    
    if (!fs.existsSync(artisanPath)) {
      const errorMsg = `Le fichier artisan est introuvable.\n\nChemin attendu: ${artisanPath}\n\nDossier Laravel existe: ${fs.existsSync(laravelPath)}\n\nVoir debug.log à:\n${debugLogPath}`;
      debugLog(`ERREUR: ${errorMsg}`, true);
      dialog.showErrorBox('Erreur d\'installation', errorMsg);
      app.quit();
      return;
    }
    
    const command = `"${phpPath}" "${artisanPath}" app:install`;
    debugLog(`Commande à exécuter: ${command}`);

    await new Promise((resolve, reject) => {
      exec(command, { cwd: laravelPath }, (error, stdout, stderr) => {
        debugLog('\n=== RÉSULTAT COMMANDE ===');
        debugLog(`stdout: ${stdout}`);
        debugLog(`stderr: ${stderr}`);
        
        if (error) {
          const errorMessage = stderr || stdout || error.message || 'Erreur inconnue';
          debugLog(`ERREUR d'installation: ${errorMessage}`, true);
          dialog.showErrorBox(
            'Erreur d\'installation', 
            `Impossible de configurer l'application.\n\nDétails : ${errorMessage}\n\nVoir debug.log à:\n${debugLogPath}`
          );
          return reject(error);
        }
        
        if (!fs.existsSync(envFile)) {
          const msg = 'Le fichier .env n\'a pas été créé par l\'installation';
          debugLog(`ERREUR: ${msg}`, true);
          dialog.showErrorBox('Erreur d\'installation', msg);
          return reject(new Error(msg));
        }
        
        debugLog('Installation terminée avec succès');
        resolve();
      });
    });
    
  } catch (error) {
    debugLog(`ERREUR dans checkFirstRun: ${error.message}`, true);
    debugLog(`Stack: ${error.stack}`, true);
    app.quit();
    throw error;
  }
}

// ===== CRÉATION DE LA FENÊTRE =====
function createWindow() {
  debugLog('\n=== CRÉATION DE LA FENÊTRE ===');
  
  try {
    mainWindow = new BrowserWindow({
      width: 1200,
      height: 800,
      show: false,
      icon: path.join(__dirname, 'assets', 'icon.ico'),
      webPreferences: {
        nodeIntegration: false,
        contextIsolation: true,
        preload: path.join(__dirname, 'preload.js')
      }
    });

    const loadingPath = path.join(__dirname, 'loading.html');
    debugLog(`Chargement de: ${loadingPath}`);
    debugLog(`loading.html existe: ${fs.existsSync(loadingPath)}`);

    mainWindow.loadFile(loadingPath).catch(err => {
      debugLog(`Erreur chargement loading.html: ${err.message}`, true);
      // En cas d'erreur, charger une page HTML basique
      mainWindow.loadURL(`data:text/html,<html><body><h1>SmartStore - Chargement...</h1></body></html>`);
    });

    mainWindow.once('ready-to-show', () => {
      debugLog('Fenêtre prête à être affichée');
      mainWindow.show();
    });

    mainWindow.on('closed', () => {
      debugLog('Fenêtre fermée');
      mainWindow = null;
    });
    
    debugLog('Fenêtre créée avec succès');
    
  } catch (err) {
    debugLog(`ERREUR création fenêtre: ${err.message}`, true);
    debugLog(`Stack: ${err.stack}`, true);
    throw err;
  }
}

// ===== DÉMARRAGE DU SERVEUR PHP (si vous en avez un) =====
async function startPhpServer() {
  debugLog('\n=== DÉMARRAGE SERVEUR PHP ===');
  
  try {
    // Si vous utilisez php-server-manager
    const PHPServer = require('php-server-manager');
    
    phpServer = new PHPServer({
      php: phpPath,
      host: '127.0.0.1',
      port: 8000,
      directory: path.join(laravelPath, 'public'),
      directives: {
        display_errors: 0,
        expose_php: 0
      }
    });

    await phpServer.run();
    debugLog(`Serveur PHP démarré sur http://127.0.0.1:8000`);
    
    // Charger l'application Laravel dans la fenêtre
    if (mainWindow) {
      mainWindow.loadURL('http://127.0.0.1:8000');
    }
    
  } catch (err) {
    debugLog(`ERREUR démarrage serveur PHP: ${err.message}`, true);
    debugLog(`Stack: ${err.stack}`, true);
    dialog.showErrorBox('Erreur serveur', `Impossible de démarrer le serveur PHP:\n${err.message}`);
    app.quit();
  }
}

// ===== ÉVÉNEMENTS DE L'APPLICATION =====
app.whenReady().then(async () => {
  debugLog('\n=== APP READY ===');
  
  try {
    // 1. Vérifier/installer l'application
    await checkFirstRun();
    
    // 2. Créer la fenêtre
    createWindow();
    
    // 3. Démarrer le serveur PHP (si nécessaire)
    await startPhpServer();
    
    debugLog('\n=== DÉMARRAGE TERMINÉ ===');
    
  } catch (err) {
    debugLog(`ERREUR dans app.whenReady: ${err.message}`, true);
    debugLog(`Stack: ${err.stack}`, true);
    dialog.showErrorBox('Erreur de démarrage', `L'application n'a pas pu démarrer:\n${err.message}\n\nVoir debug.log à:\n${debugLogPath}`);
    app.quit();
  }
});

app.on('window-all-closed', () => {
  debugLog('\n=== TOUTES LES FENÊTRES FERMÉES ===');
  
  // Arrêter le serveur PHP
  if (phpServer) {
    try {
      phpServer.close();
      debugLog('Serveur PHP arrêté');
    } catch (err) {
      debugLog(`Erreur arrêt serveur PHP: ${err.message}`, true);
    }
  }
  
  if (process.platform !== 'darwin') {
    app.quit();
  }
});

app.on('activate', () => {
  debugLog('\n=== ACTIVATION APP ===');
  if (BrowserWindow.getAllWindows().length === 0) {
    createWindow();
  }
});

app.on('will-quit', () => {
  debugLog('\n=== APPLICATION VA QUITTER ===');
});

debugLog('=== FIN DU CHARGEMENT DE MAIN.JS ===\n');