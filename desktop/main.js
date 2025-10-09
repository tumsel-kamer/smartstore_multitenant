/**
 * Main pour SmartStore - Version Corrigée
 * @author BANG NTEME Jean-Baptiste
 * @version 2.0.0
 */

// ===== FIX POUR LE CHEMIN SQLite DANS .env =====
/**
 * Convertit un chemin Windows en format compatible .env
 * @param {string} windowsPath - Chemin Windows avec backslashes
 * @returns {string} - Chemin avec forward slashes
 */
function normalizePathForEnv(windowsPath) {
  return windowsPath.replace(/\\/g, '/');
}

const { app, BrowserWindow, dialog, ipcMain } = require('electron');
const { spawnSync, exec } = require('child_process');
const path = require('path');
const fs = require('fs');
const { createMenu } = require('./menu');
const Store = require('electron-store').default;
const keytar = require('keytar');

// ===== VARIABLES GLOBALES =====
let mainWindow = null;
let phpServer = null;
const store = new Store();
const KEYTAR_SERVICE = 'SmartStoreApp';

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

let portableDir;
if (isDev) {
  portableDir = path.join(__dirname, '..'); // dev: repo root
} else {
  portableDir = path.dirname(app.getPath('exe')); // packaged: ressources à côté de l'exe
}

let laravelPath, phpPath;
if (isDev) {
  laravelPath = path.join(portableDir);
  phpPath = path.join(portableDir, 'php-portable', 'php.exe');
} else {
  laravelPath = path.join(process.resourcesPath, 'smartstore');
  phpPath = path.join(process.resourcesPath, 'php', 'php.exe');
}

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
      const tempLog = path.join(app.getPath ? app.getPath('temp') : '.', 'smartstore-debug.log');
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
  debugLog(`Electron version: ${process.versions && process.versions.electron ? process.versions.electron : 'unknown'}`);
  debugLog(`Platform: ${process.platform}`);
  debugLog(`Arch: ${process.arch}`);
  debugLog(`app.isPackaged: ${app.isPackaged}`);
  debugLog(`portableDir: ${portableDir}`);
  debugLog(`laravelPath: ${laravelPath}`);
  debugLog(`phpPath: ${phpPath}`);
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
    // Regex plus robuste: capture VALUE même s'il y a des espaces ou des guillemets
    const re = new RegExp(`^\\s*${variableName}\\s*=\\s*(?:\"([^\"]*)\"|'([^']*)'|([^#\\r\\n]*))`, 'm');
    const match = envContent.match(re);
    if (match) {
      const value = (match[1] || match[2] || match[3] || '').toString().trim();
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
async function getSecret(account) {
  try {
    return await keytar.getPassword(KEYTAR_SERVICE, account);
  } catch (error) {
    debugLog(`Erreur keytar (getSecret pour ${account}): ${error.message}`, true);
    return null;
  }
}

async function setSecret(account, password) {
  try {
    await keytar.setPassword(KEYTAR_SERVICE, account, password);
  } catch (error) {
    debugLog(`Erreur keytar (setSecret pour ${account}): ${error.message}`, true);
  }
}

// ===== GÉNÉRATION DU CONTENU .ENV (CORRIGÉ) =====
async function generateEnvContent(storeEnvContent) {
  try {
    const dbPassword = await getSecret('DB_PASSWORD') || '';
    const apiKey = await getSecret('SMARTSTORE_API_KEY') || '';
    
    const dbMode = store.get('DB_MODE') || 'monoposte';
    
    let finalEnvContent = (storeEnvContent || '').trim();
    
    // ✅ IMPORTANT : Préserver APP_KEY si elle existe déjà
    const existingEnvPath = path.join(laravelPath, '.env');
    let existingAppKey = null;
    
    if (fs.existsSync(existingEnvPath)) {
      const existingContent = fs.readFileSync(existingEnvPath, 'utf8');
      const appKeyMatch = existingContent.match(/^APP_KEY=(.+)$/m);
      if (appKeyMatch && appKeyMatch[1]) {
        existingAppKey = appKeyMatch[1].trim();
        debugLog(`🔑 APP_KEY existante préservée: ${existingAppKey.substring(0, 20)}...`);
      }
    }
    
    // Ajouter APP_KEY si on en a une
    if (existingAppKey) {
      // Vérifier si APP_KEY n'est pas déjà dans storeEnvContent
      if (!/^APP_KEY=/m.test(finalEnvContent)) {
        finalEnvContent = `APP_KEY=${existingAppKey}\n${finalEnvContent}`;
      }
    }
    
    finalEnvContent += '\n\n# Database Configuration';
    
    if (dbMode === 'monoposte') {
      const sqlitePath = path.join(laravelPath, 'database', 'database.sqlite');
      const normalizedPath = normalizePathForEnv(sqlitePath);
      debugLog(`Configuration SQLite avec chemin: ${normalizedPath}`);
      
      finalEnvContent += `\nDB_CONNECTION=sqlite`;
      finalEnvContent += `\nDB_DATABASE="${normalizedPath}"`;
    } else {
      const dbConfig = {
        host: store.get('DB_HOST') || '127.0.0.1',
        database: store.get('DB_DATABASE') || 'smartstore',
        username: store.get('DB_USERNAME') || 'root',
        port: store.get('DB_PORT') || '3306'
      };
      
      debugLog(`Configuration MySQL: ${dbConfig.host}:${dbConfig.port}/${dbConfig.database}`);
      
      finalEnvContent += `\nDB_CONNECTION=mysql`;
      finalEnvContent += `\nDB_HOST="${dbConfig.host}"`;
      finalEnvContent += `\nDB_PORT="${dbConfig.port}"`;
      finalEnvContent += `\nDB_DATABASE="${dbConfig.database}"`;
      finalEnvContent += `\nDB_USERNAME="${dbConfig.username}"`;
      finalEnvContent += `\nDB_PASSWORD="${dbPassword}"`;
    }
    
    finalEnvContent += `\nSMARTSTORE_API_KEY="${apiKey}"`;
    
    // Forcer le cache et la session en fichier pour monoposte
    finalEnvContent += `\n\n# Cache & Session Configuration`;
    finalEnvContent += `\nCACHE_DRIVER=file`;
    finalEnvContent += `\nCACHE_STORE=file`;
    finalEnvContent += `\nSESSION_DRIVER=file`;
    finalEnvContent += `\nQUEUE_CONNECTION=sync\n`;

    debugLog('Fichier .env généré avec succès');
    return finalEnvContent;
  } catch (error) {
    debugLog(`Erreur génération .env: ${error.message}`, true);
    return storeEnvContent;
  }
}

// ===== VÉRIFICATION DU FICHIER .ENV =====
function verifyEnvFile() {
  const envPath = path.join(laravelPath, '.env');
  
  if (!fs.existsSync(envPath)) {
    debugLog('Fichier .env introuvable lors de la vérification', true);
    return false;
  }
  
  const envContent = fs.readFileSync(envPath, 'utf8');
  const dbLineMatch = envContent.match(/DB_DATABASE\s*=\s*"?(.+?)"?\r?\n/);
  
  if (dbLineMatch) {
    const dbPath = dbLineMatch[1];
    debugLog(`Chemin DB_DATABASE trouvé: ${dbPath}`);
    
    // warning: backslashes non échappés
    if (dbPath.includes('\\') && !dbPath.includes('\\\\')) {
      debugLog('⚠️ ATTENTION: Le chemin DB contient des backslashes non échappés!', true);
      return false;
    }
    
    const normalizedPath = dbPath.replace(/\//g, path.sep);
    if (fs.existsSync(normalizedPath)) {
      debugLog('✅ Fichier de base de données trouvé');
      return true;
    } else {
      debugLog(`⚠️ Fichier de base de données introuvable: ${normalizedPath}`, true);
      return false;
    }
  }
  
  return false;
}

// ===== SÉLECTION DE LA BOUTIQUE AU DÉMARRAGE =====
async function selectStoreAtStartup() {
  debugLog('\n=== SÉLECTION DE LA BOUTIQUE ===');
  
  const storesDir = path.join(laravelPath, 'config', 'stores');
  const mainEnvFile = path.join(laravelPath, '.env');

  if (!fs.existsSync(storesDir)) {
    debugLog(`Le dossier des boutiques '${storesDir}' n'existe pas. Démarrage normal.`);
    if (!fs.existsSync(mainEnvFile)) {
      dialog.showErrorBox('Erreur de configuration', `Fichier de configuration introuvable. Le dossier 'config/stores' est manquant.`);
      app.quit();
      return false;
    }
    return true;
  }

  const storeFiles = fs.readdirSync(storesDir).filter(file => file.endsWith('.env'));

  if (storeFiles.length === 0) {
    dialog.showErrorBox('Erreur de configuration', `Aucun fichier de configuration de boutique (.env) trouvé dans le dossier 'config/stores'.`);
    app.quit();
    return false;
  }

  if (storeFiles.length === 1) {
    debugLog(`Une seule boutique trouvée ('${storeFiles[0]}'). Sélection automatique.`);
    const storeEnvContent = fs.readFileSync(path.join(storesDir, storeFiles[0]), 'utf8');
    const finalEnvContent = await generateEnvContent(storeEnvContent);
    fs.writeFileSync(mainEnvFile, finalEnvContent);
    verifyEnvFile();
    return true;
  }

  const storeNames = storeFiles.map(file => file.replace('.env', ''));

  const { response } = await dialog.showMessageBox(null, {
    type: 'question',
    title: 'Sélection de la boutique',
    message: 'Veuillez choisir la boutique à ouvrir :',
    buttons: [...storeNames, 'Annuler'],
    cancelId: storeNames.length
  });

  if (response === storeNames.length) {
    app.quit();
    return false;
  } else {
    const selectedStoreFile = storeFiles[response];
    debugLog(`Boutique sélectionnée: '${storeNames[response]}'. Copie de '${selectedStoreFile}' vers '.env'.`);
    const storeEnvContent = fs.readFileSync(path.join(storesDir, selectedStoreFile), 'utf8');
    const finalEnvContent = await generateEnvContent(storeEnvContent);
    fs.writeFileSync(mainEnvFile, finalEnvContent);
    store.set('lastSelectedStore', storeNames[response]);
    verifyEnvFile();
    return true;
  }
}

const cacheFiles = [
    path.join(laravelPath, 'bootstrap', 'cache', 'config.php'),
    path.join(laravelPath, 'bootstrap', 'cache', 'services.php'),
    path.join(laravelPath, 'bootstrap', 'cache', 'packages.php')
];

cacheFiles.forEach(file => {
    if (fs.existsSync(file)) {
        try {
          fs.unlinkSync(file);
          console.log(`Cache supprimé: ${path.basename(file)}`);
        } catch (err) {
          debugLog(`Impossible de supprimer cache ${file}: ${err.message}`, true);
        }
    }
});

// ===== GESTION DE LA CONFIGURATION INITIALE =====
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

    ipcMain.handleOnce('save-secrets', async (event, secrets) => {
      try {
        debugLog('Secrets reçus depuis la fenêtre de configuration.');
        debugLog(`Mode sélectionné: ${secrets.db_mode}`);
        
        store.set('DB_MODE', secrets.db_mode);
        
        if (secrets.db_mode === 'multipostes') {
          await setSecret('DB_PASSWORD', secrets.db_password || '');
          store.set('DB_HOST', secrets.db_host);
          store.set('DB_DATABASE', secrets.db_name);
          store.set('DB_USERNAME', secrets.db_user);
          store.set('DB_PORT', secrets.db_port || '3306');
        }

        debugLog('Configuration sauvegardée.');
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
  };
});

async function ensureConfigIsSet() {
  if (!store.get('DB_MODE')) {
    debugLog('Configuration du mode de base de données non trouvée. Lancement de la fenêtre de setup.');
    await createSetupWindow();
  }
}

// ===== FONCTION: EXÉCUTION DES MIGRATIONS LARAVEL (SYNC) =====
function runLaravelMigrations(phpPathLocal, laravelPathLocal) {
  try {
    // Vérifications préalables
    if (!fs.existsSync(phpPathLocal)) {
      debugLog(`Impossible d'exécuter les migrations: php introuvable (${phpPathLocal})`, true);
      return { ok: false, message: 'php introuvable' };
    }
    const artisanPath = path.join(laravelPathLocal, 'artisan');
    if (!fs.existsSync(artisanPath)) {
      debugLog(`Impossible d'exécuter les migrations: artisan introuvable (${artisanPath})`, true);
      return { ok: false, message: 'artisan introuvable' };
    }

    const dbPath = path.join(laravelPathLocal, 'database', 'database.sqlite');

    // Crée le fichier sqlite s'il n'existe pas
    if (!fs.existsSync(dbPath)) {
      fs.mkdirSync(path.dirname(dbPath), { recursive: true });
      fs.writeFileSync(dbPath, '');
      debugLog('🆕 Base SQLite créée:', false);
      debugLog(dbPath);
    }

    debugLog('⚙️  Exécution de php artisan migrate --force...');
    // spawnSync avec cwd=laravelPathLocal; utilise phpPathLocal et passe "artisan" en argument
    const result = spawnSync(phpPathLocal, ['artisan', 'migrate', '--force'], {
      cwd: laravelPathLocal,
      encoding: 'utf-8',
      windowsHide: true,
      timeout: 120000 // 2 min au cas où
    });

    if (result.error) {
      debugLog(`Erreur spawnSync migrations: ${result.error.message}`, true);
      return { ok: false, message: result.error.message };
    }

    if (result.stdout) debugLog(`[migrate stdout]: ${result.stdout}`);
    if (result.stderr) debugLog(`[migrate stderr]: ${result.stderr}`, true);

    if (result.status === 0) {
      debugLog('✅ Migrations exécutées avec succès');
      return { ok: true };
    } else {
      debugLog(`❌ Migrations échouées (status ${result.status})`, true);
      return { ok: false, status: result.status, stdout: result.stdout, stderr: result.stderr };
    }

  } catch (error) {
    debugLog(`Erreur pendant la vérification des migrations: ${error.message}`, true);
    return { ok: false, message: error.message };
  }
}

// ===== EXÉCUTION DE COMMANDES ARTISAN (PROMISIFIED) =====
function executeArtisanCommand(command) {
  return new Promise((resolve, reject) => {
    const artisanPath = path.join(laravelPath, 'artisan');
    const sanitizedCommand = command; // garder tel quel; attention à l'injection si on passe des valeurs user-controlled
    const fullCommand = `"${phpPath}" "${artisanPath}" ${sanitizedCommand}`;
    debugLog(`Exécution de la commande Artisan : ${fullCommand}`);

    exec(fullCommand, { cwd: laravelPath, windowsHide: true, timeout: 120000 }, (error, stdout, stderr) => {
      debugLog(`[Artisan stdout pour '${command}']:\n${stdout}`);
      if (stderr) {
        debugLog(`[Artisan stderr pour '${command}']:\n${stderr}`, true);
      }

      const hasPhpError = stderr && (
        /Parse error/i.test(stderr) || 
        /Fatal error/i.test(stderr) ||
        /Connection refused/i.test(stderr)
      );

      if (error || hasPhpError) {
        let errorMessage = stderr || stdout || (error ? error.message : 'Erreur inconnue');
        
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

// ===== VÉRIFICATION DES LOGS LARAVEL =====
function checkLaravelLogs() {
  const logPath = path.join(laravelPath, 'storage', 'logs', 'laravel.log');
  
  debugLog('\n=== VÉRIFICATION LOGS LARAVEL ===');
  debugLog(`Chemin du log: ${logPath}`);
  
  if (fs.existsSync(logPath)) {
    try {
      const logs = fs.readFileSync(logPath, 'utf8');
      const lines = logs.split('\n').slice(-100).join('\n');
      debugLog('\n=== LOGS LARAVEL (100 dernières lignes) ===');
      debugLog(lines);
      debugLog('=== FIN LOGS LARAVEL ===\n');
    } catch (err) {
      debugLog(`Erreur lecture logs Laravel: ${err.message}`, true);
    }
  } else {
    debugLog(`Fichier de log Laravel introuvable: ${logPath}`, true);
    debugLog('Vérification de l\'existence du dossier storage/logs...');
    
    const logsDir = path.join(laravelPath, 'storage', 'logs');
    if (fs.existsSync(logsDir)) {
      const files = fs.readdirSync(logsDir);
      debugLog(`Fichiers dans storage/logs: ${files.join(', ')}`);
    } else {
      debugLog('Le dossier storage/logs n\'existe pas!', true);
    }
  }
}

// ===== VÉRIFICATION PREMIÈRE EXÉCUTION =====
async function checkFirstRun() {
  debugLog('\n=== CHECK FIRST RUN ===');
  
  try {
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
      path.join(laravelPath, 'bootstrap', 'cache'),
      path.join(laravelPath, 'database')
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

    const sqlitePath = path.join(laravelPath, 'database', 'database.sqlite');
    if (!fs.existsSync(sqlitePath)) {
      debugLog('Création du fichier database.sqlite...');
      fs.writeFileSync(sqlitePath, '');
      debugLog(`Fichier SQLite créé: ${sqlitePath}`);
    }

    debugLog('Vérification des permissions...');
    const bootstrapCacheDir = path.join(laravelPath, 'bootstrap', 'cache');

    try {
      const cacheFiles = fs.readdirSync(bootstrapCacheDir);
      cacheFiles.forEach(file => {
        if (file !== '.gitignore') {
          try {
            fs.unlinkSync(path.join(bootstrapCacheDir, file));
            debugLog(`Cache supprimé: ${file}`);
          } catch (err) {
            debugLog(`Impossible de supprimer ${file}: ${err.message}`, true);
          }
        }
      });
    } catch (err) {
      debugLog(`Erreur nettoyage cache: ${err.message}`, true);
    }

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
      message: 'L\'application va maintenant être configurée pour son premier lancement.\nCela peut prendre quelques instants.',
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
      const errorMsg = `Le fichier PHP est introuvable.\n\nChemin attendu: ${phpPath}\n\nVoir debug.log à :\n${debugLogPath}`;
      debugLog(`ERREUR: ${errorMsg}`, true);
      dialog.showErrorBox('Erreur d\'installation', errorMsg);
      app.quit();
      return;
    }
    
    if (!fs.existsSync(artisanPath)) {
      const errorMsg = `Le fichier artisan est introuvable.\n\nChemin attendu: ${artisanPath}\n\nVoir debug.log à :\n${debugLogPath}`;
      debugLog(`ERREUR: ${errorMsg}`, true);
      dialog.showErrorBox('Erreur d\'installation', errorMsg);
      app.quit();
      return;
    }
    
    try {
      const dbMode = store.get('DB_MODE', 'monoposte');
      let command = 'app:install';

      if (dbMode === 'multipostes') {
        const dbHost = store.get('DB_HOST', '127.0.0.1');
        const dbPort = store.get('DB_PORT', '3306');
        const dbDatabase = store.get('DB_DATABASE', 'smartstore');
        const dbUsername = store.get('DB_USERNAME', 'root');
        const dbPassword = await getSecret('DB_PASSWORD') || '';

        command += ` --driver=mysql`;
        command += ` --host="${dbHost}"`;
        command += ` --port="${dbPort}"`;
        command += ` --database="${dbDatabase}"`;
        command += ` --username="${dbUsername}"`;
        command += ` --password="${dbPassword}"`;
      } else {
        command += ` --driver=sqlite`;
      }

      await executeArtisanCommand(command);

      if (!fs.existsSync(envFile)) {
        const msg = "La commande d'installation s'est terminée mais le fichier .env n'a pas été créé.";
        debugLog(`ERREUR: ${msg}`, true);
        dialog.showErrorBox('Erreur d\'installation', msg);
        throw new Error(msg);
      }
      debugLog('Installation terminée avec succès');
    } catch (error) {
      app.quit();
      return;
    }
    
  } catch (error) {
    debugLog(`ERREUR dans checkFirstRun: ${error.message}`, true);
    debugLog(`Stack: ${error.stack}`, true);
    app.quit();
    throw error;
  }
}

// ===== GÉNÉRATION DE LA CLÉ D'APPLICATION =====
async function ensureAppKey() {
  const envFile = path.join(laravelPath, '.env');
  
  if (!fs.existsSync(envFile)) {
    debugLog('Fichier .env non trouvé, impossible de vérifier APP_KEY');
    return;
  }
  
  // Lire le contenu du .env
  const envContent = fs.readFileSync(envFile, 'utf8');
  
  // Vérifier si APP_KEY existe et n'est pas vide
  const appKeyMatch = envContent.match(/^APP_KEY=(.+)$/m);
  
  if (!appKeyMatch || !appKeyMatch[1] || appKeyMatch[1].trim() === '') {
    debugLog('⚠️ APP_KEY manquante, génération en cours...');
    
    try {
      // Exécuter php artisan key:generate
      await executeArtisanCommand('key:generate --force');
      debugLog('✅ APP_KEY générée avec succès');
    } catch (error) {
      debugLog(`❌ Erreur génération APP_KEY: ${error.message}`, true);
      
      // Plan B : Générer manuellement une clé
      const crypto = require('crypto');
      const randomKey = crypto.randomBytes(32).toString('base64');
      const newAppKey = `base64:${randomKey}`;
      
      debugLog('🔧 Génération manuelle de APP_KEY...');
      
      // Ajouter ou remplacer APP_KEY dans .env
      let newEnvContent;
      if (appKeyMatch) {
        // Remplacer l'ancienne valeur vide
        newEnvContent = envContent.replace(/^APP_KEY=.*$/m, `APP_KEY=${newAppKey}`);
      } else {
        // Ajouter APP_KEY en début de fichier
        newEnvContent = `APP_KEY=${newAppKey}\n${envContent}`;
      }
      
      fs.writeFileSync(envFile, newEnvContent);
      debugLog(`✅ APP_KEY générée manuellement: ${newAppKey.substring(0, 20)}...`);
    }
  } else {
    debugLog(`✅ APP_KEY présente: ${appKeyMatch[1].substring(0, 20)}...`);
  }
}

// ===== GESTIONNAIRES IPC - VERSION CORRIGÉE COMPLÈTE =====
function setupIpcHandlers() {
  debugLog('\n=== CONFIGURATION DES GESTIONNAIRES IPC ===');
  
  // Handler pour les actions du menu
  ipcMain.on('menu-action', (event, action) => {
    debugLog(`Action menu reçue: ${action}`);
    
    if (mainWindow && mainWindow.webContents) {
      mainWindow.webContents.send('menu-action', action);
      debugLog(`Événement 'menu-action' avec l'action '${action}' envoyé à la fenêtre de rendu.`);
    }
  });

  // Écouteur pour mettre à jour le menu avec les permissions de l'utilisateur
    // ✅ CORRECTION MAJEURE : Handler qui accepte un objet {permissions, roles}
  ipcMain.on('update-menu-permissions', (event, data) => {
    debugLog('📥 Réception des permissions pour mise à jour du menu.');
    debugLog(`Type de données reçues: ${typeof data}`);
    debugLog(`Données brutes: ${JSON.stringify(data)}`);
    
    if (mainWindow) {
      let permissions = [];
      let roles = [];
      
      // Gérer différents formats de données
      if (Array.isArray(data)) {
        // Si c'est un tableau simple (ancien format)
        permissions = data;
        debugLog('⚠️ Format ancien détecté (tableau simple)');
      } else if (data && typeof data === 'object') {
        // Si c'est un objet (nouveau format)
        permissions = data.permissions || [];
        roles = data.roles || [];
        debugLog('✅ Format nouveau détecté (objet structuré)');
      }
      
      debugLog(`📋 Permissions extraites (${permissions.length}): ${permissions.join(', ') || 'Aucune'}`);
      debugLog(`👥 Rôles extraits (${roles.length}): ${roles.join(', ') || 'Aucun'}`);
      
      // Créer le menu avec les permissions et rôles
      const { createMenu } = require('./menu');
      createMenu(mainWindow, debugLog, permissions, roles);
      
      debugLog('✅ Menu mis à jour avec succès');
    } else {
      debugLog('❌ mainWindow est null, impossible de mettre à jour le menu', true);
    }
  });

  // ✅ NOUVEAU : Handler pour forcer le rafraîchissement depuis le frontend
  ipcMain.handle('refresh-menu', async () => {
    try {
      debugLog('🔄 Rafraîchissement manuel du menu demandé');
      
      // Récupérer les permissions depuis Laravel
      const fetch = require('node-fetch');
      const response = await fetch('http://127.0.0.1:8000/api/v1/user/permissions', {
        method: 'GET',
        headers: {
          'Accept': 'application/json',
          'Cookie': '' // Note: Les cookies doivent être gérés côté client
        }
      });
      
      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }
      
      const data = await response.json();
      debugLog(`Permissions récupérées: ${JSON.stringify(data)}`);
      
      // Mettre à jour le menu
      if (mainWindow) {
        const { createMenu } = require('./menu');
        createMenu(mainWindow, debugLog, data.permissions || [], data.roles || []);
      }
      
      debugLog('✅ Menu rafraîchi avec succès');
      return { success: true };
    } catch (error) {
      debugLog(`❌ Erreur refresh menu: ${error.message}`, true);
      return { success: false, error: error.message };
    }
  });

  // ✅ NOUVEAU : Handler pour obtenir l'état actuel des permissions
  ipcMain.handle('get-current-permissions', async () => {
    try {
      debugLog('🔍 Demande de l\'état actuel des permissions');
      
      // Ici on pourrait stocker les permissions dans une variable globale
      // Pour l'instant, on retourne juste un succès
      return { success: true };
    } catch (error) {
      debugLog(`❌ Erreur get-current-permissions: ${error.message}`, true);
      return { success: false, error: error.message };
    }
  });
 
  debugLog('Gestionnaires IPC configurés');
}

// ===== CRÉATION DE LA FENÊTRE =====
function createWindow() {
  debugLog('\n=== CRÉATION DE LA FENÊTRE ===');
  
  const logoPathFromEnv = getEnvVariable('ACTIVE_STORE_LOGO');
  let windowIconPath = path.join(__dirname, 'assets', 'icon.ico');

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
    
    // Créer le menu initial avec des permissions vides (tout est désactivé par défaut)
    // Il sera mis à jour dès que l'utilisateur sera connecté.
    function createWindow() {
      debugLog('\n=== CRÉATION DE LA FENÊTRE ===');
      
      const logoPathFromEnv = getEnvVariable('ACTIVE_STORE_LOGO');
      let windowIconPath = path.join(__dirname, 'assets', 'icon.ico');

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
        
        // ✅ CORRECTION : Créer le menu initial avec permissions vides ET passer les rôles
        const { createMenu } = require('./menu');
        createMenu(mainWindow, debugLog, [], []);
        debugLog('Menu initial créé (désactivé par défaut)');
        
        debugLog('Fenêtre créée avec succès');
        
      } catch (err) {
        debugLog(`ERREUR création fenêtre: ${err.message}`, true);
        debugLog(`Stack: ${err.stack}`, true);
        throw err;
      }
    }
    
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
        display_errors: 1,
        display_startup_errors: 1,
        error_reporting: 'E_ALL',
        expose_php: 0
      }
    });

    phpServer.stdout?.on('data', (data) => {
      debugLog(`[PHP stdout] ${data.toString()}`);
    });

    phpServer.stderr?.on('data', (data) => {
      debugLog(`[PHP stderr] ${data.toString()}`, true);
    });

    await phpServer.run();
    debugLog(`Serveur PHP démarré sur http://127.0.0.1:8000`);

    await new Promise(resolve => setTimeout(resolve, 2000));
    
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

// ===== ÉVÉNEMENTS DE L'APPLICATION (CORRIGÉ) =====
app.whenReady().then(async () => {
  debugLog('\n=== APP READY ===');
  
  try {
    // 1. Sélection de la boutique
    const canContinue = await selectStoreAtStartup();
    if (!canContinue) {
      return;
    }

    // 2. Configuration initiale (DB mode, etc.)
    await ensureConfigIsSet();
    
    // 3. Vérification première installation + création fichiers
    await checkFirstRun();
    
    // 4. ✅ CRITIQUE : Générer APP_KEY AVANT tout le reste
    await ensureAppKey();
    
    // 5. Nettoyer le cache Laravel (important après modification .env)
    debugLog('🧹 Nettoyage du cache Laravel...');
    try {
      await executeArtisanCommand('config:clear');
      await executeArtisanCommand('cache:clear');
      debugLog('✅ Cache nettoyé');
    } catch (error) {
      debugLog(`⚠️ Impossible de nettoyer le cache: ${error.message}`);
    }
    
    // 6. Exécuter les migrations
    debugLog('🗄️ Vérification des migrations...');
    const migrateResult = runLaravelMigrations(phpPath, laravelPath);
    if (!migrateResult.ok) {
      debugLog(`⚠️ Migrations result: ${JSON.stringify(migrateResult)}`, true);
      
      // Ne pas bloquer l'app, mais afficher un warning
      dialog.showMessageBox(null, {
        type: 'warning',
        title: 'Avertissement Migrations',
        message: 'Les migrations de base de données ont échoué.',
        detail: 'L\'application va démarrer mais certaines fonctionnalités peuvent ne pas fonctionner.\n\nConsultez debug.log pour plus de détails.',
        buttons: ['Continuer']
      });
    } else {
      debugLog('✅ Migrations terminées avec succès');
    }

    // 7. Configuration IPC
    setupIpcHandlers();
    
    // 8. Créer la fenêtre
    createWindow();
    
    // 9. Démarrer le serveur PHP
    await startPhpServer();
    
    // 10. Vérifier les logs après démarrage
    setTimeout(() => {
      checkLaravelLogs();
    }, 3000);
    
    debugLog('\n=== ✅ DÉMARRAGE TERMINÉ ===');
    
  } catch (err) {
    debugLog(`❌ ERREUR dans app.whenReady: ${err.message}`, true);
    debugLog(`Stack: ${err.stack}`, true);
    
    dialog.showErrorBox(
      'Erreur de démarrage', 
      `L'application n'a pas pu démarrer:\n\n${err.message}\n\nConsultez debug.log à :\n${debugLogPath}`
    );
    
    app.quit();
  }
});

app.on('window-all-closed', () => {
  debugLog('\n=== TOUTES LES FENÊTRES FERMÉES ===');
  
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
