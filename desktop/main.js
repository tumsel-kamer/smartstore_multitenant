const { app, BrowserWindow, dialog, ipcMain } = require('electron');
const path = require('path');
const fs = require('fs');
const { exec } = require('child_process');
const { createMenu } = require('./menu');
const Store = require('electron-store').default;
const keytar = require('keytar');
 

// ===== VARIABLES GLOBALES (DÉCLARÉES EN PREMIER) =====
let mainWindow = null;
let phpServer = null;
const store = new Store();
const KEYTAR_SERVICE = 'SmartStoreApp'; // Nom du service pour keytar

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

// ===== LECTURE DE LA CONFIGURATION .ENV =====
function getEnvVariable(variableName) {
  const envPath = path.join(laravelPath, '.env');
  debugLog(`Lecture de la variable d'environnement '${variableName}' depuis ${envPath}`);
  if (!fs.existsSync(envPath)) {
    debugLog(`Fichier .env non trouvé à l'emplacement: ${envPath}`, true);
    return null;
  }

  try {
    const envContent = fs.readFileSync(envPath, 'utf8');
    const match = envContent.match(new RegExp(`^${variableName}=(.*)`, 'm'));
    if (match && match[1]) {
      const value = match[1].replace(/["']/g, '').trim();
      debugLog(`Variable '${variableName}' trouvée avec la valeur: '${value}'`);
      return value;
    }
  } catch (error) {
    debugLog(`Erreur lors de la lecture du fichier .env: ${error.message}`, true);
  }
  debugLog(`Variable '${variableName}' non trouvée.`);
  return null;
}

// ===== GESTION SÉCURISÉE DES SECRETS =====

/**
 * Récupère un secret depuis le gestionnaire d'identifiants de l'OS.
 * @param {string} account - Le nom du compte/clé du secret (ex: 'DB_PASSWORD').
 * @returns {Promise<string|null>} Le secret ou null s'il n'est pas trouvé.
 */
async function getSecret(account) {
  try {
    return await keytar.getPassword(KEYTAR_SERVICE, account);
  } catch (error) {
    debugLog(`Erreur keytar (getSecret pour ${account}): ${error.message}`, true);
    return null;
  }
}

/**
 * Sauvegarde un secret dans le gestionnaire d'identifiants de l'OS.
 * @param {string} account - Le nom du compte/clé du secret.
 * @param {string} password - Le secret à stocker.
 */
async function setSecret(account, password) {
  try {
    await keytar.setPassword(KEYTAR_SERVICE, account, password);
  } catch (error) {
    debugLog(`Erreur keytar (setSecret pour ${account}): ${error.message}`, true);
  }
}

/**
 * Génère le contenu du fichier .env final en fusionnant la config de la boutique
 * et les secrets stockés de manière sécurisée.
 */
async function generateEnvContent(storeEnvContent) {
  const apiKey = await getSecret('SMARTSTORE_API_KEY') || '';
  // Ajoutez ici d'autres secrets si nécessaire
  let finalEnvContent = storeEnvContent;
  finalEnvContent += `\nDB_PASSWORD=${dbPassword}`;
  retalEnvContent += `\nSMARTSTORE_API_KEY=${apiKey}`;
}

// ===== SÉLECTION DE LA BOUTIQUE AU DÉMARRAGE =====
async function selectStore() {
  debugLog('\n=== SÉLECTION DE LA BOUTIQUE ===');
  const storesDir = path.join(laravelPath, 'config', 'stores');
  const mainEnvFile = path.join(laravelPath, '.env');

  if (!fs.existsSync(storesDir)) {
    debugLog(`Le dossier des boutiques '${storesDir}' n'existe pas. Démarrage normal.`, true);
    // Si le dossier n'existe pas, on s'assure qu'un .env existe pour éviter une erreur Laravel
    if (!fs.existsSync(mainEnvFile)) {
      dialog.showErrorBox('Erreur de configuration', `Fichier de configuration introuvable. Le dossier 'config/stores' est manquant.`);
      app.quit();
    }
    return;
  }

  const storeFiles = fs.readdirSync(storesDir).filter(file => file.endsWith('.env'));

  if (storeFiles.length === 0) {
    dialog.showErrorBox('Erreur de configuration', `Aucun fichier de configuration de boutique (.env) trouvé dans le dossier 'config/stores'.`);
    app.quit();
    return;
  }

  if (storeFiles.length === 1) {
    debugLog(`Une seule boutique trouvée ('${storeFiles[0]}'). Sélection automatique.`);
    fs.copyFileSync(path.join(storesDir, storeFiles[0]), mainEnvFile);
    return;
  }

  const storeNames = storeFiles.map(file => file.replace('.env', ''));

  const { response, checkboxChecked } = await dialog.showMessageBox(null, {
    type: 'question',
    title: 'Sélection de la boutique',
    message: 'Veuillez choisir la boutique à ouvrir :',
    buttons: [...storeNames, 'Annuler'],
    cancelId: storeNames.length
  });

  if (response === storeNames.length) { // L'utilisateur a cliqué sur "Annuler"
    app.quit();
    return false; // Indique que le démarrage doit s'arrêter
  } else {
    const selectedStoreFile = storeFiles[response];
    debugLog(`Boutique sélectionnée: '${storeNames[response]}'. Copie de '${selectedStoreFile}' vers '.env'.`);
    const storeEnvContent = fs.readFileSync(path.join(storesDir, selectedStoreFile), 'utf8');

    // Récupérer la configuration de la base de données depuis le store et keytar
    const dbConfig = {
      db_connection: store.get('DB_CONNECTION'),
      db_host: store.get('DB_HOST'),
      db_database: store.get('DB_DATABASE'),
      db_username: store.get('DB_USERNAME'),
      db_password: await getSecret('DB_PASSWORD') || ''
    };
    const finalEnvContent = await generateEnvContent(storeEnvContent, dbConfig);
    fs.writeFileSync(mainEnvFile, finalEnvContent);
    store.set('lastSelectedStore', storeNames[response]); // Sauvegarde du choix
    return true; // Indique que le démarrage peut continuer
  }

}

//====GESTION DE LA CONFIGURATION INITIALE =====

/**
 * Crée et affiche la fenêtre de configuration initiale.
 * @returns {Promise<void>} Une promesse qui se résout quand la configuration est terminée.
 */
function createSetupWindow() {
  return new Promise((resolve, reject) => {
    const setupWindow = new BrowserWindow({
      width: 500,
      height: 600,
      webPreferences: {
        preload: path.join(__dirname, 'setup-preload.js'),
        nodeIntegration: false,
        contextIsolation: true,
      },
      resizable: false,
      title: 'Configuration Initiale',
    });

    // Gérer la soumission du formulaire depuis la fenêtre de rendu
    ipcMain.handleOnce('save-secrets', async (event, secrets) => {
      try {
        debugLog('Secrets reçus depuis la fenêtre de configuration.');
        await setSecret('DB_PASSWORD', secrets.db_password || '');
        
        // Sauvegarder les infos non-sensibles dans electron-store
        store.set('DB_HOST', secrets.db_host);
        store.set('DB_DATABASE', secrets.db_name);
        store.set('DB_USERNAME', secrets.db_user);

        debugLog('Secrets et configuration DB sauvegardés.');
        setupWindow.close();
        resolve();
        return { success: true };
      } catch (error) {
        debugLog(`Erreur lors de la sauvegarde des secrets: ${error.message}`, true);
        return { success: false, error: error.message };
      }
    });

    setupWindow.loadFile(path.join(__dirname, 'setup.html'));
    setupWindow.once('ready-to-show', () => setupWindow.show());
    setupWindow.on('closed', () => {
      reject(new Error('Setup window closed'));
    });
  });
}

ipcMain.handle('get-store-config', async () => {
  return {
    db_connection: store.get('DB_CONNECTION') || 'sqlite',
    db_host: store.get('DB_HOST') || '127.0.0.1',
    db_database: store.get('DB_DATABASE') || 'smartstore',
    db_username: store.get('DB_USERNAME') || 'root',
    db_password: await getSecret('DB_PASSWORD') || '',
    apiKey: await getSecret('SMARTSTORE_API_KEY') || '',
    selectedStore: store.get('lastSelectedStore') || '',
    // ... autres paramètres non sensibles
  };
});


async function ensureConfigIsSet() {
  if (!store.get('DB_HOST')) { // On vérifie une config non-sensible
    debugLog('Configuration de la base de données non trouvée. Lancement de la fenêtre de setup.');
    await createSetupWindow();
  }
}

/**
 * Exécute une commande Artisan de manière sécurisée et robuste.
 * @param {string} command - La commande Artisan à exécuter (ex: 'app:install').
 * @returns {Promise<string>} Le stdout de la commande en cas de succès.
 */
function executeArtisanCommand(command) {
  return new Promise((resolve, reject) => {
    const artisanPath = path.join(laravelPath, 'artisan');
    const fullCommand = `"${phpPath}" "${artisanPath}" ${command}`;
    debugLog(`Exécution de la commande Artisan : ${fullCommand}`);

    exec(fullCommand, { cwd: laravelPath }, (error, stdout, stderr) => {
      debugLog(`[Artisan stdout pour '${command}']:\n${stdout}`);
      if (stderr) {
        debugLog(`[Artisan stderr pour '${command}']:\n${stderr}`, true);
      }

      // Même sans 'error', stderr peut contenir des erreurs PHP fatales.
      const hasPhpError = stderr && (
        /Parse error/i.test(stderr) || 
        /Fatal error/i.test(stderr) ||
        /Connection refused/i.test(stderr)
      );

      if (error || hasPhpError) {
        let errorMessage = stderr || stdout || (error ? error.message : 'Erreur inconnue');
        
        // Simplifier les messages d'erreur courants
        if (/Connection refused/i.test(errorMessage)) {
          errorMessage = "La connexion à la base de données a été refusée. Veuillez vérifier que le serveur MySQL est démarré et que les informations de connexion sont correctes.";
        } else if (/Access denied for user/i.test(errorMessage)) {
          errorMessage = "Accès refusé pour l'utilisateur de la base de données. Vérifiez le nom d'utilisateur et le mot de passe.";
        } else if (/Unknown database/i.test(errorMessage)) {
          errorMessage = "Base de données inconnue. Assurez-vous que le nom de la base de données est correct et qu'elle a été créée.";
        }

        const detailedError = `Impossible d'exécuter la commande 'php artisan ${command}'.\n\nDétails : ${errorMessage}\n\nConsultez le fichier debug.log pour plus d'informations.`;
        dialog.showErrorBox('Erreur Artisan', detailedError);
        return reject(new Error(detailedError));
      }

      resolve(stdout);
    });
  });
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
      path.join(laravelPath, 'storage', 'app'),
      path.join(laravelPath, 'storage', 'app', 'public'),
      path.join(laravelPath, 'storage', 'app', 'backups'),
      path.join(laravelPath, 'bootstrap', 'cache')
    ];

    debugLog('Création des dossiers Laravel nécessaires...');
    requiredDirs.forEach(dir => {
      if (!fs.existsSync(dir)) {
        try {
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
      message: 'L\'application va maintenant être configurée pour son premier lancement.\n'+
      'Cela peut prendre quelques instants.',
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
      const errorMsg = `Le fichier PHP est introuvable.\n\nChemin attendu: ${phpPath}\n\nDossier parent existe: ${fs.existsSync(path.dirname(phpPath))}\n\nVoir debug.log à :\n${debugLogPath}`;
      debugLog(`ERREUR: ${errorMsg}`, true);
      dialog.showErrorBox('Erreur d\'installation', errorMsg);
      app.quit();
      return;
    }
    
    if (!fs.existsSync(artisanPath)) {
      const errorMsg = `Le fichier artisan est introuvable.\n\nChemin attendu: ${artisanPath}\n\nDossier Laravel existe: ${fs.existsSync(laravelPath)}\n\nVoir debug.log à :\n${debugLogPath}`;
      debugLog(`ERREUR: ${errorMsg}`, true);
      dialog.showErrorBox('Erreur d\'installation', errorMsg);
      app.quit();
      return;
    }
    
    try {
      await executeArtisanCommand('app:install');
      if (!fs.existsSync(envFile)) {
        const msg = "La commande d'installation s'est terminée mais le fichier .env n'a pas été créé.";
        debugLog(`ERREUR: ${msg}`, true);
        dialog.showErrorBox('Erreur d\'installation', msg);
        throw new Error(msg);
      }
      debugLog('Installation terminée avec succès');
    } catch (error) {
      // L'erreur est déjà loggée et affichée par executeArtisanCommand
      app.quit();
      return; // Arrête l'exécution
    }
    
  } catch (error) {
    debugLog(`ERREUR dans checkFirstRun: ${error.message}`, true);
    debugLog(`Stack: ${error.stack}`, true);
    app.quit();
    throw error;
  }
}

// ===== GESTIONNAIRES IPC POUR LES ACTIONS DU MENU =====
function setupIpcHandlers() {
  debugLog('\n=== CONFIGURATION DES GESTIONNAIRES IPC ===');
  
  // Les actions du menu seront reçues ici
  ipcMain.on('menu-action', (event, action) => {
    debugLog(`Action menu reçue: ${action}`);
    
    // Si votre application Laravel gère les routes, vous pouvez envoyer l'action
    // au processus de rendu qui redirigera vers la bonne route Laravel
    if (mainWindow && mainWindow.webContents) {
      mainWindow.webContents.send('menu-action', action);
    }
  });
  
  debugLog('Gestionnaires IPC configurés');
}

// ===== CRÉATION DE LA FENÊTRE =====
function createWindow() {
  debugLog('\n=== CRÉATION DE LA FENÊTRE ===');
  
  // Récupérer le chemin du logo depuis le fichier .env
  const logoPathFromEnv = getEnvVariable('ACTIVE_STORE_LOGO');
  let windowIconPath = path.join(__dirname, 'assets', 'icon.ico'); // Icône par défaut

  if (logoPathFromEnv) {
    const potentialIconPath = path.join(laravelPath, 'public', logoPathFromEnv);
    if (fs.existsSync(potentialIconPath)) {
      windowIconPath = potentialIconPath;
      debugLog(`Icône de la fenêtre définie sur : ${windowIconPath}`);
    } else {
      debugLog(`Logo configuré (${potentialIconPath}) non trouvé. Utilisation de l'icône par défaut.`, true);
    }
  }

  try {
    mainWindow = new BrowserWindow({
      width: 1200,
      height: 800,
      show: false,
      icon: windowIconPath,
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
    
    // Créer le menu après la fenêtre
    createMenu(mainWindow, debugLog);
    
    debugLog('Fenêtre créée avec succès');
    
  } catch (err) {
    debugLog(`ERREUR création fenêtre: ${err.message}`, true);
    debugLog(`Stack: ${err.stack}`, true);
    throw err;
  }
}

// ===== DÉMARRAGE DU SERVEUR PHP =====
async function startPhpServer() {
  debugLog('\n=== DÉMARRAGE SERVEUR PHP ===');
  
  try {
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
  
  // 0. Demander à l'utilisateur de choisir une boutique
  const canContinue = await selectStore();
  if (!canContinue) {
   
  // 0.5. S'assurer que la configuration des secrets est faite (pour le mode multipostes)
  await ensureConfigIsSet(); return; // Arrête le processus si l'utilisateur a annulé
  }

  try {
    // 1. Configurer les gestionnaires IPC
    setupIpcHandlers();
    
    // 2. Vérifier/installer l'application
    await checkFirstRun();
    
    // 3. Créer la fenêtre (et le menu)
    createWindow();
    
    // 4. Démarrer le serveur PHP
    await startPhpServer();
    
    debugLog('\n=== DÉMARRAGE TERMINÉ ===');
    
  } catch (err) {
    debugLog(`ERREUR dans app.whenReady: ${err.message}`, true);
    debugLog(`Stack: ${err.stack}`, true);
    dialog.showErrorBox('Erreur de démarrage', `L'application n'a pas pu démarrer:\n${err.message}\n\nVoir debug.log à :\n${debugLogPath}`);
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