// desktop/main.js
const { app, BrowserWindow, dialog, shell, ipcMain, Menu } = require('electron'); // Supprimé: autoUpdater
const path = require('path');
const { PhpServerManager } = require('php-server-manager');
const { exec } = require('child_process');
const fs = require('fs');

let mainWindow;
let phpServer;
let serverUrl;

// Détermine si l'application est packagée ou en développement
const isDev = !app.isPackaged;
const appBasePath = isDev ? path.join(__dirname, '..') : path.join(process.resourcesPath, 'app');
const laravelPath = isDev ? path.join(__dirname, '..') : appBasePath;

async function checkFirstRun() {
  const envFile = path.join(laravelPath, '.env');
  if (fs.existsSync(envFile)) {
    return; // Déjà installé
  }

  // Afficher une boîte de dialogue pour informer l'utilisateur
  dialog.showMessageBox(null, {
    type: 'info',
    title: 'Première configuration',
    message: 'L\'application va maintenant être configurée pour son premier lancement. Cela peut prendre quelques instants.',
    buttons: ['OK']
  });

  const phpPath = path.join(appBasePath, 'php', 'php.exe');
  const artisanPath = path.join(laravelPath, 'artisan');
  const command = `"${phpPath}" "${artisanPath}" app:install --quiet`;

  try {
    await new Promise((resolve, reject) => {
      exec(command, { cwd: laravelPath }, (error, stdout, stderr) => {
        if (error) {
          console.error('Erreur d\'installation:', stderr);
          dialog.showErrorBox('Erreur d\'installation', `Impossible de configurer l'application. Détails : ${stderr}`);
          return reject(error);
        }
        console.log('Installation terminée:', stdout);
        resolve();
      });
    });
  } catch (error) {
    // L'erreur est déjà affichée, on quitte l'application
    app.quit();
    throw error; // Empêche la suite de l'exécution
  }
}

function createWindow() {
    // Créer la fenêtre du navigateur.
    mainWindow = new BrowserWindow({
        width: 1280,
        height: 800,
        icon: path.join(__dirname, 'assets', 'icon.ico'),
        webPreferences: {
            // Ligne ajoutée : Lier notre script de preload
            preload: path.join(__dirname, 'preload.js'),
            nodeIntegration: false,
            contextIsolation: true,
        },
        show: false, // Ne pas montrer la fenêtre tout de suite
    });


    // Afficher une page de chargement pendant que le serveur démarre
    mainWindow.loadFile(path.join(__dirname, 'loading.html'));
    mainWindow.once('ready-to-show', () => {
        mainWindow.show();
        // Charger l'URL de l'application Laravel une fois le serveur prêt
        mainWindow.loadURL(serverUrl);
    });

    // Gérer les liens externes pour qu'ils s'ouvrent dans le navigateur par défaut
    mainWindow.webContents.setWindowOpenHandler(({ url }) => {
        shell.openExternal(url);
        return { action: 'deny' };
    });

    // Ouvrir les DevTools automatiquement en mode développement
    if (isDev) mainWindow.webContents.openDevTools();

    mainWindow.on('closed', () => mainWindow = null);
}

function startPhpServer() {
    // Configuration du serveur PHP
    const serverConfig = {
        php: path.join(appBasePath, 'php', 'php.exe'), // Chemin vers un PHP portable
        host: '127.0.0.1',
        port: 8000, // Port standard pour Laravel
        root: path.join(laravelPath, 'public'),
        router: path.join(laravelPath, 'server.php')
    };

    phpServer = new PhpServerManager(serverConfig);

    // Démarrer le serveur PHP
    phpServer.run()
        .then(() => {
            serverUrl = `http://${phpServer.host}:${phpServer.port}`;
            console.log(`Serveur PHP démarré sur ${serverUrl}`);
            createWindow(); // Créer la fenêtre une fois le serveur démarré
        })
        .catch(error => {
            console.error('Erreur au démarrage du serveur PHP', error);
            dialog.showErrorBox('Erreur critique', 'Impossible de démarrer le serveur PHP interne. L\'application va se fermer.');
            app.quit();
        });
}

// --- CRÉATION DU MENU PERSONNALISÉ ---
const menuTemplate = [
  {
    label: 'Fichier',
    submenu: [
      {
        label: 'Sauvegarder les données',
        accelerator: 'CmdOrCtrl+S',
        enabled: !!mainWindow, // Désactiver si aucune fenêtre n'est ouverte
        click: () => {
          // On peut déclencher la logique de sauvegarde directement ici
          // ou envoyer un événement à la fenêtre pour qu'elle le gère.
          if (mainWindow) {
            mainWindow.webContents.send('trigger-backup');
          }
        }
      },
      {
        label: 'Restaurer une sauvegarde',
        accelerator: 'CmdOrCtrl+O',
        enabled: !!mainWindow, // Désactiver si aucune fenêtre n'est ouverte
        click: () => {
          if (mainWindow) {
            mainWindow.webContents.send('trigger-restore');
          }
        }
      },
      { type: 'separator' },
      { role: 'quit', label: 'Quitter' }
    ]
  },
  {
    label: 'Édition',
    submenu: [
      { role: 'undo', label: 'Annuler' },
      { role: 'redo', label: 'Rétablir' },
      { type: 'separator' },
      { role: 'cut', label: 'Couper' },
      { role: 'copy', label: 'Copier' },
      { role: 'paste', label: 'Coller' },
      { role: 'selectAll', label: 'Tout sélectionner' }
    ]
  },
  {
    label: 'Affichage',
    submenu: [
      { role: 'reload', label: 'Recharger' },
      { role: 'forceReload', label: 'Forcer le rechargement' },
      { role: 'toggleDevTools', label: 'Outils de développement' },
    ]
  }
];

const menu = Menu.buildFromTemplate(menuTemplate);
Menu.setApplicationMenu(menu);

app.on('ready', async () => {
    // Construire et appliquer le menu ici, après que l'app soit prête
    const menu = Menu.buildFromTemplate(menuTemplate);
    Menu.setApplicationMenu(menu);
    try {
        await checkFirstRun();
        startPhpServer();
    } catch (error) {
        // Si checkFirstRun échoue et quitte, cet événement ne devrait pas continuer.
        console.error("Échec du processus de démarrage après checkFirstRun.");
    }
});

app.on('window-all-closed', () => {
    if (process.platform !== 'darwin') {
        app.quit();
    }
});

// Arrêter le serveur PHP à la fermeture de l'application
app.on('quit', () => {
    if (phpServer) {
        phpServer.close();
        console.log('Serveur PHP arrêté.');
    }
});

app.on('activate', () => {
    if (mainWindow === null) {
        createWindow();
    }
});

// --- GESTION DES SAUVEGARDES ---
ipcMain.handle('backup-database', async () => {
  const dbPath = path.join(laravelPath, 'database', 'database.sqlite');

  // 1. Vérifier si la base de données existe
  if (!fs.existsSync(dbPath)) {
    return { success: false, message: 'Le fichier de la base de données est introuvable.' };
  }

  // 2. Ouvrir la boîte de dialogue "Enregistrer sous"
  const { canceled, filePath } = await dialog.showSaveDialog(mainWindow, {
    title: 'Sauvegarder la base de données',
    defaultPath: `backup-smartstore-${new Date().toISOString().slice(0, 10)}.sqlite`,
    filters: [
      { name: 'Fichiers SQLite', extensions: ['sqlite'] },
      { name: 'Tous les fichiers', extensions: ['*'] }
    ]
  });

  if (canceled || !filePath) {
    return { success: false, message: 'Sauvegarde annulée par l\'utilisateur.' };
  }

  // 3. Copier le fichier de la base de données
  fs.copyFileSync(dbPath, filePath);
  return { success: true, message: `Sauvegarde réussie dans : ${filePath}` };
});

// --- GESTION DE LA RESTAURATION ---
ipcMain.handle('restore-database', async () => {
  // 1. Demander à l'utilisateur de choisir le fichier de sauvegarde
  const { canceled, filePaths } = await dialog.showOpenDialog(mainWindow, {
    title: 'Restaurer la base de données',
    properties: ['openFile'],
    filters: [
      { name: 'Fichiers SQLite', extensions: ['sqlite'] },
      { name: 'Tous les fichiers', extensions: ['*'] }
    ]
  });

  if (canceled || filePaths.length === 0) {
    return { success: false, message: 'Restauration annulée.' };
  }

  const backupPath = filePaths[0];
  const dbPath = path.join(laravelPath, 'database', 'database.sqlite');

  // 2. Demander une confirmation TRÈS claire
  const { response } = await dialog.showMessageBox(mainWindow, {
    type: 'warning',
    title: 'Confirmation de la restauration',
    message: 'Êtes-vous absolument certain de vouloir restaurer cette sauvegarde ?',
    detail: 'Toutes vos données actuelles seront définitivement perdues et remplacées par les données de la sauvegarde. Cette action est irréversible.',
    buttons: ['Restaurer', 'Annuler'],
    defaultId: 1, // 'Annuler' est le bouton par défaut
    cancelId: 1
  });

  if (response === 1) { // 1 est 'Annuler'
    return { success: false, message: 'Restauration annulée par l\'utilisateur.' };
  }

  // 3. Procéder à la restauration en redémarrant l'application
  try {
    fs.copyFileSync(backupPath, dbPath);
    console.log(`Base de données restaurée depuis : ${backupPath}`);
    app.relaunch();
    app.quit();
    return { success: true }; // Ne sera probablement pas atteint, mais c'est une bonne pratique
  } catch (error) {
    console.error('Erreur lors de la restauration:', error);
    return { success: false, message: `Échec de la restauration : ${error.message}` };
  }
});

// --- GESTION DES ÉVÉNEMENTS DU MENU ---
// Ces événements sont déclenchés par les clics dans le menu "Fichier"
ipcMain.on('trigger-backup-from-window', async () => {
  const result = await ipcMain.invoke('backup-database');
  if (result.success) {
    dialog.showMessageBox(mainWindow, { type: 'info', title: 'Succès', message: result.message });
  } else if (result.message !== 'Sauvegarde annulée par l\'utilisateur.') {
    dialog.showErrorBox('Erreur', result.message);
  }
});

ipcMain.on('trigger-restore-from-window', async () => {
  const result = await ipcMain.invoke('restore-database');
  if (!result.success && result.message !== 'Restauration annulée.') {
    dialog.showErrorBox('Erreur', result.message);
  }
});
  }
});
