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
const isDev = process.env.NODE_ENV !== 'production';
const appBasePath = app.isPackaged ? process.resourcesPath : path.join(__dirname, '..');
const laravelPath = app.isPackaged ? path.join(process.resourcesPath, 'app') : path.join(__dirname, '..');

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

  const phpPath = app.isPackaged ? path.join(process.resourcesPath, 'php', 'php.exe') : path.join(__dirname, 'php', 'php.exe');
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
        php: app.isPackaged ? path.join(process.resourcesPath, 'php', 'php.exe') : path.join(__dirname, 'php', 'php.exe'), // Chemin vers un PHP portable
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

function runArtisanCommand(command, args = []) {
  const phpPath = isPackaged ? path.join(appBasePath, 'php', 'php.exe') : path.join(__dirname, 'php', 'php.exe');
  const artisanPath = path.join(laravelPath, 'artisan');
  const fullCommand = `"${phpPath}" "${artisanPath}" ${command} ${args.join(' ')}`;

  return new Promise((resolve, reject) => {
    exec(fullCommand, { cwd: laravelPath }, (error, stdout, stderr) => {
      if (error) return reject(new Error(stderr || error.message));
      resolve(stdout);
    });
  });
}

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

// Logique de sauvegarde avant de quitter
app.on('before-quit', async (event) => {
    // Empêche la fermeture immédiate pour laisser le temps de faire la sauvegarde
    // Note: 'before-quit' est plus fiable pour les opérations asynchrones.

    // --- Logique de sauvegarde automatique quotidienne ---
    const userDataPath = app.getPath('userData'); // Dossier fiable pour stocker les données de l'app
    const lastBackupFilePath = path.join(userDataPath, 'last-backup-date.txt');
    const today = new Date().toISOString().slice(0, 10); // Format YYYY-MM-DD

    let lastBackupDate = '';
    if (fs.existsSync(lastBackupFilePath)) {
        lastBackupDate = fs.readFileSync(lastBackupFilePath, 'utf8');
    }

    // Si la dernière sauvegarde ne date pas d'aujourd'hui, on en fait une nouvelle.
    if (lastBackupDate !== today) {
        console.log('Lancement de la sauvegarde automatique quotidienne...');
        event.preventDefault(); // On empêche la fermeture uniquement si une sauvegarde est nécessaire
        try {
            // Exécute la commande de sauvegarde sans nom de fichier pour un horodatage automatique
            await runArtisanCommand('smartstore:backup-db');
            // Met à jour le fichier avec la date du jour pour ne pas refaire la sauvegarde le même jour
            fs.writeFileSync(lastBackupFilePath, today, 'utf8');
            console.log('Sauvegarde automatique terminée avec succès.');
        } catch (error) {
            console.error('Échec de la sauvegarde automatique:', error.message);
            // On ne bloque pas la fermeture en cas d'échec, mais on le consigne.
        }
    }
});

// Arrêter le serveur PHP à la fermeture de l'application
app.on('quit', () => {
    // --- Arrêt propre du serveur ---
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
ipcMain.handle('backup-database', async (event) => {
  const { canceled, filePath } = await dialog.showSaveDialog(mainWindow, {
    title: 'Sauvegarder la base de données',
    defaultPath: `backup-smartstore-${new Date().toISOString().slice(0, 10)}.zip`,
    filters: [
      { name: 'Archives ZIP', extensions: ['zip'] },
      { name: 'Tous les fichiers', extensions: ['*'] }
    ]
  });

  if (canceled || !filePath) {
    return { success: false, message: 'Sauvegarde annulée.' };
  }

  try {
    // Utilise la commande Artisan pour créer une sauvegarde ZIP propre
    const filenameWithoutExt = path.basename(filePath, '.zip');    
    
    // L'astuce est de créer la sauvegarde dans son dossier par défaut, puis de la déplacer.
    const output = await runArtisanCommand('smartstore:backup-db', [`--filename=${filenameWithoutExt}`]);
    
    // Extraire le chemin du fichier créé depuis la sortie de la commande (plus robuste)
    const createdFilePathMatch = output.match(/Fichier\s*:\s*<comment>(.*?)<\/comment>/);
    if (!createdFilePathMatch) {
      throw new Error("Impossible de trouver le chemin du fichier de sauvegarde dans la sortie de la commande Artisan.");
    }
    const sourcePath = createdFilePathMatch[1].trim();

    // Déplacer le fichier vers l'emplacement choisi par l'utilisateur
    fs.renameSync(sourcePath, filePath);

    return { success: true, message: `Sauvegarde réussie : ${filePath}` };
  } catch (error) {
    console.error('Erreur lors de la sauvegarde:', error);
    return { success: false, message: `Échec de la sauvegarde : ${error.message}` };
  }
});

// --- GESTION DE LA RESTAURATION ---
ipcMain.handle('restore-database', async (event) => {
  // 1. Demander à l'utilisateur de choisir le fichier de sauvegarde
  const { canceled, filePaths } = await dialog.showOpenDialog(mainWindow, {
    title: 'Restaurer la base de données',
    properties: ['openFile'],
    filters: [
      { name: 'Archives ZIP', extensions: ['zip'] },
      { name: 'Tous les fichiers', extensions: ['*'] }
    ]
  });

  if (canceled || filePaths.length === 0) {
    return { success: false, message: 'Restauration annulée.' };
  }

  const backupPath = filePaths[0];

  // 3. Procéder à la restauration en redémarrant l'application
  try {
    // La commande Artisan gère déjà la confirmation, mais une confirmation Electron est plus "native".
    const { response } = await dialog.showMessageBox(mainWindow, {
      type: 'warning',
      title: 'Confirmation de la restauration',
      message: 'Êtes-vous absolument certain de vouloir restaurer cette sauvegarde ?',
      detail: 'Toutes vos données actuelles seront définitivement perdues et remplacées par les données de la sauvegarde. L\'application va redémarrer.',
      buttons: ['Restaurer', 'Annuler'],
      defaultId: 1,
      cancelId: 1
    });

    if (response === 1) { // 1 est 'Annuler'
      return { success: false, message: 'Restauration annulée.' };
    }

    // Exécute la commande Artisan. Le "--force" est nécessaire pour bypasser la confirmation en ligne de commande.
    await runArtisanCommand('smartstore:restore-db', [`"${backupPath}"`, '--force']);

    dialog.showMessageBox(mainWindow, { type: 'info', title: 'Succès', message: 'Restauration réussie. L\'application va maintenant redémarrer.' });

    // Redémarrer l'application pour que les changements prennent effet
    app.relaunch();
    app.exit(); // Utiliser exit() pour une fermeture plus immédiate après relaunch
    return { success: true }; // Ne sera probablement pas atteint, mais c'est une bonne pratique
  } catch (error) {
    console.error('Erreur lors de la restauration:', error);
    return { success: false, message: `Échec de la restauration : ${error.message}` };
  }
});

// --- GESTION DES ÉVÉNEMENTS DU MENU ---
// Ces événements sont déclenchés par les clics dans le menu "Fichier"
ipcMain.on('trigger-backup', async () => {
    const result = await ipcMain.invoke('backup-database');
    if (result.success) {
        dialog.showMessageBox(mainWindow, { type: 'info', title: 'Succès', message: result.message });
    } else if (result.message !== 'Sauvegarde annulée.') {
        dialog.showErrorBox('Erreur de sauvegarde', result.message);
    }
});

ipcMain.on('trigger-restore', async () => {
    const result = await ipcMain.invoke('restore-database');
    // Si la restauration échoue avant le redémarrage, on affiche une erreur.
    if (!result.success && result.message !== 'Restauration annulée.') {
        dialog.showErrorBox('Erreur de restauration', result.message);
    }
});

// --- GESTION DE LA PAGE DE SAUVEGARDES ---

// Lister les fichiers de sauvegarde
ipcMain.handle('list-backups', async () => {
    const backupPath = path.join(storage_path('app/backups'));
    if (!fs.existsSync(backupPath)) {
        return []; // Retourne un tableau vide si le dossier n'existe pas
    }

    try {
        const files = fs.readdirSync(backupPath);
        const backupDetails = files
            .filter(file => path.extname(file) === '.zip')
            .map(file => {
                const filePath = path.join(backupPath, file);
                const stats = fs.statSync(filePath);
                return {
                    name: file,
                    size: stats.size,
                    date: stats.mtime.toISOString(),
                };
            })
            .sort((a, b) => new Date(b.date) - new Date(a.date)); // Trier par date, du plus récent au plus ancien

        return backupDetails;
    } catch (error) {
        console.error('Erreur lors du listage des sauvegardes:', error);
        throw new Error('Impossible de lire le dossier des sauvegardes.');
    }
});

// Restaurer depuis un nom de fichier spécifique
ipcMain.handle('restore-backup-from-file', async (event, filename) => {
    const backupFilePath = path.join(storage_path('app/backups'), filename);

    if (!fs.existsSync(backupFilePath)) {
        return { success: false, message: 'Fichier de sauvegarde introuvable.' };
    }

    // On utilise la même logique que la restauration manuelle, y compris la confirmation et le redémarrage
    return await ipcMain.invoke('restore-database', backupFilePath);
});

// Supprimer un fichier de sauvegarde
ipcMain.handle('delete-backup', async (event, filename) => {
    const backupFilePath = path.join(storage_path('app/backups'), filename);

    if (!fs.existsSync(backupFilePath)) {
        return { success: false, message: 'Fichier de sauvegarde introuvable.' };
    }

    try {
        fs.unlinkSync(backupFilePath);
        return { success: true, message: `La sauvegarde "${filename}" a été supprimée.` };
    } catch (error) {
        console.error(`Erreur lors de la suppression de ${filename}:`, error);
        return { success: false, message: `Échec de la suppression : ${error.message}` };
    }
});

// Télécharger une sauvegarde spécifique
ipcMain.handle('download-backup', async (event, filename) => {
    const sourcePath = path.join(storage_path('app/backups'), filename);

    if (!fs.existsSync(sourcePath)) {
        return { success: false, message: 'Fichier de sauvegarde introuvable.' };
    }

    const { canceled, filePath } = await dialog.showSaveDialog(mainWindow, {
        title: 'Télécharger la sauvegarde',
        defaultPath: filename,
        filters: [
            { name: 'Archives ZIP', extensions: ['zip'] },
            { name: 'Tous les fichiers', extensions: ['*'] }
        ]
    });

    if (canceled || !filePath) {
        return { success: false, message: 'Téléchargement annulé.' };
    }

    try {
        fs.copyFileSync(sourcePath, filePath);
        return { success: true, message: `Sauvegarde téléchargée avec succès dans : ${filePath}` };
    } catch (error) {
        console.error('Erreur lors de la copie de la sauvegarde:', error);
        return { success: false, message: `Échec du téléchargement : ${error.message}` };
    }
});

// Helper pour obtenir le chemin du storage de Laravel
function storage_path(subpath = '') {
    return path.join(laravelPath, 'storage', subpath);
}
