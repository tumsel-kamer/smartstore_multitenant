// desktop/main.js
const { app, BrowserWindow, dialog, shell } = require('electron');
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

function createWindow() {
    // Créer la fenêtre du navigateur.
    mainWindow = new BrowserWindow({
        width: 1280,
        height: 800,
        icon: path.join(__dirname, 'icon.ico'),
        webPreferences: {
            nodeIntegration: false,
            contextIsolation: true,
        },
        show: false, // Ne pas montrer la fenêtre tout de suite
    });

    // Afficher une page de chargement
    mainWindow.loadFile(path.join(__dirname, 'loading.html'));
    mainWindow.once('ready-to-show', () => {
        mainWindow.show();
    });

    // Charger l'URL de l'application Laravel
    mainWindow.loadURL(serverUrl);

    // Gérer les liens externes pour qu'ils s'ouvrent dans le navigateur par défaut
    mainWindow.webContents.setWindowOpenHandler(({ url }) => {
        shell.openExternal(url);
        return { action: 'deny' };
    });

    // Optionnel: ouvrir les outils de développement en mode dev
    if (isDev) {
        mainWindow.webContents.openDevTools();
    }

    mainWindow.on('closed', () => {
        mainWindow = null;
    });
}

async function checkFirstRun() {
    const envFile = path.join(laravelPath, '.env');
    if (!fs.existsSync(envFile)) {
        return new Promise((resolve, reject) => {
            const phpPath = path.join(appBasePath, 'php', 'php.exe');
            const artisanPath = path.join(laravelPath, 'artisan');
            const command = `"${phpPath}" "${artisanPath}" app:install --quiet`;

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
    }
    return Promise.resolve();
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
            console.log(`Serveur PHP démarré sur http://${phpServer.host}:${phpServer.port}`);

            // Créer la fenêtre du navigateur.
            mainWindow = new BrowserWindow({
                width: 1280,
                height: 800,
                icon: path.join(__dirname, 'icon.ico'),
                webPreferences: {
                    nodeIntegration: false,
                    contextIsolation: true,
                }
            });

            // Charger l'URL de l'application Laravel
            mainWindow.loadURL(`http://${phpServer.host}:${phpServer.port}`);

            // Optionnel: ouvrir les outils de développement en mode dev
            if (isDev) {
                mainWindow.webContents.openDevTools();
            }

            mainWindow.on('closed', () => {
                mainWindow = null;
            });
        })
        .catch(error => {
            console.error('Erreur au démarrage du serveur PHP', error);
            dialog.showErrorBox('Erreur critique', 'Impossible de démarrer le serveur PHP interne. L\'application va se fermer.');
            app.quit();
        });
}

app.on('ready', createWindow);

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
