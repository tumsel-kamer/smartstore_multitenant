const { app, Menu, shell, dialog } = require('electron');

function createMenu(mainWindow, debugLog) {
  const isMac = process.platform === 'darwin';
  
  debugLog('\n=== CRÉATION DU MENU ===');

  const template = [
    // Menu Fichier
    {
      label: 'Fichier',
      submenu: [
        {
          label: 'Nouveau document',
          accelerator: 'CmdOrCtrl+N',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-document');
          }
        },
        { type: 'separator' },
        {
          label: 'Importer des données',
          accelerator: 'CmdOrCtrl+I',
          click: () => {
            mainWindow.webContents.send('menu-action', 'import-data');
          }
        },
        {
          label: 'Exporter',
          submenu: [
            {
              label: 'Exporter en PDF',
              click: () => {
                mainWindow.webContents.send('menu-action', 'export-pdf');
              }
            },
            {
              label: 'Exporter en Excel',
              click: () => {
                mainWindow.webContents.send('menu-action', 'export-excel');
              }
            },
            {
              label: 'Exporter en CSV',
              click: () => {
                mainWindow.webContents.send('menu-action', 'export-csv');
              }
            }
          ]
        },
        { type: 'separator' },
        {
          label: 'Sauvegarder',
          accelerator: 'CmdOrCtrl+S',
          click: () => {
            mainWindow.webContents.send('menu-action', 'save');
          }
        },
        { type: 'separator' },
        {
          label: 'Paramètres',
          accelerator: 'CmdOrCtrl+,',
          click: () => {
            mainWindow.webContents.send('menu-action', 'settings');
          }
        },
        { type: 'separator' },
        isMac ? { role: 'close', label: 'Fermer' } : { role: 'quit', label: 'Quitter' }
      ]
    },

    // Menu Ventes
    {
      label: 'Ventes & Commandes',
      submenu: [
        {
          label: 'Nouvelle vente',
          accelerator: 'CmdOrCtrl+Shift+V',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-sale');
          }
        },
        {
          label: 'Nouvelle commande',
          accelerator: 'CmdOrCtrl+Shift+C',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-order');
          }
        },
        { type: 'separator' },
        {
          label: 'Liste des ventes',
          click: () => {
            mainWindow.webContents.send('menu-action', 'sales-list');
          }
        },
        {
          label: 'Liste des commandes',
          click: () => {
            mainWindow.webContents.send('menu-action', 'orders-list');
          }
        },
        { type: 'separator' },
        {
          label: 'Factures',
          click: () => {
            mainWindow.webContents.send('menu-action', 'invoices');
          }
        },
        {
          label: 'Devis',
          click: () => {
            mainWindow.webContents.send('menu-action', 'quotes');
          }
        }
      ]
    },

    // Menu Produits
    {
      label: 'Produits & Clients',
      submenu: [
        {
          label: 'Nouveau produit',
          accelerator: 'CmdOrCtrl+Shift+P',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-product');
          }
        },
        {
          label: 'Catalogue produits',
          click: () => {
            mainWindow.webContents.send('menu-action', 'products-catalog');
          }
        },
        {
          label: 'Catégories',
          click: () => {
            mainWindow.webContents.send('menu-action', 'categories');
          }
        },
        { type: 'separator' },
        {
          label: 'Gestion du stock',
          click: () => {
            mainWindow.webContents.send('menu-action', 'stock-management');
          }
        },
        {
          label: 'Inventaire',
          click: () => {
            mainWindow.webContents.send('menu-action', 'inventory');
          }
        },
        { type: 'separator' },
        {
          label: 'Nouveau client',
          accelerator: 'CmdOrCtrl+Shift+N',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-client');
          }
        },
        {
          label: 'Liste des clients',
          click: () => {
            mainWindow.webContents.send('menu-action', 'clients-list');
          }
        }
      ]
    },

    // Dans le menu "Finances"
    {
        label: 'Finances',
        submenu: [
            {
                label: 'Tableau de bord financier',
                accelerator: 'Ctrl+Shift+F',
                click: () => {
                    mainWindow.webContents.send('menu-action', 'financial-dashboard');
                }
            },
            { type: 'separator' },
            {
                label: 'Créances',
                submenu: [
                    {
                        label: 'Liste des créances',
                        click: () => {
                            mainWindow.webContents.send('menu-action', 'receivables');
                        }
                    },
                    {
                        label: 'Rapports créances',
                        click: () => {
                            mainWindow.webContents.send('menu-action', 'receivables-reports');
                        }
                    },
                ]
            },
            { type: 'separator' },
            {
                label: 'Paiements',
                click: () => {
                    mainWindow.webContents.send('menu-action', 'payments');
                }
            },
            {
                label: 'Dépenses',
                click: () => {
                    mainWindow.webContents.send('menu-action', 'expenses');
                }
            },
            { type: 'separator' },
            {
                label: 'Rapports financiers',
                click: () => {
                    mainWindow.webContents.send('menu-action', 'financial-reports');
                }
            },
        ]
    },

    // Menu Rapports
    {
      label: 'Rapports & Admin',
      submenu: [
        {
          label: 'Rapport des ventes',
          click: () => {
            mainWindow.webContents.send('menu-action', 'sales-report');
          }
        },
        {
          label: 'Rapport des stocks',
          click: () => {
            mainWindow.webContents.send('menu-action', 'stock-report');
          }
        },
        {
          label: 'Rapport clients',
          click: () => {
            mainWindow.webContents.send('menu-action', 'clients-report');
          }
        },
        {
          label: 'Statistiques',
          click: () => {
            mainWindow.webContents.send('menu-action', 'statistics');
          }
        }
      ]
    },

    // Menu Outils
    {
      label: 'Outils',
      submenu: [
        {
          label: 'Paramètres généraux',
          click: () => {
            mainWindow.webContents.send('menu-action', 'general-settings');
          }
        },
        {
          label: 'Gestion des utilisateurs',
          click: () => {
            mainWindow.webContents.send('menu-action', 'users-management');
          }
        },
        { type: 'separator' },
        {
          label: 'Sauvegarde & Restauration',
          click: () => {
            mainWindow.webContents.send('menu-action', 'backup-restore');
          }
        },
        { type: 'separator' },
        {
          label: 'Outils de développement',
          accelerator: isMac ? 'Alt+Command+I' : 'Ctrl+Shift+I',
          click: () => {
            mainWindow.webContents.toggleDevTools();
          }
        },
        {
          label: 'Recharger',
          accelerator: 'CmdOrCtrl+R',
          click: () => {
            mainWindow.reload();
          }
        }
      ]
    },

    // Menu Aide
    {
      label: 'Aide',
      submenu: [
        {
          label: 'Documentation',
          click: async () => {
            await shell.openExternal('https://votre-site.com/docs');
          }
        },
        {
          label: 'Raccourcis clavier',
          click: () => {
            mainWindow.webContents.send('menu-action', 'keyboard-shortcuts');
          }
        },
        { type: 'separator' },
        {
          label: 'Vérifier les mises à jour',
          click: () => {
            mainWindow.webContents.send('menu-action', 'check-updates');
          }
        },
        { type: 'separator' },
        {
          label: 'À propos de SmartStore',
          click: () => {
            mainWindow.webContents.send('menu-action', 'about');
          }
        }
      ]
    }
  ];

  // Menu spécial pour macOS
  if (isMac) {
    template.unshift({
      label: app.name,
      submenu: [
        { role: 'about', label: 'À propos de SmartStore' },
        { type: 'separator' },
        { role: 'services', label: 'Services' },
        { type: 'separator' },
        { role: 'hide', label: 'Masquer SmartStore' },
        { role: 'hideOthers', label: 'Masquer les autres' },
        { role: 'unhide', label: 'Tout afficher' },
        { type: 'separator' },
        { role: 'quit', label: 'Quitter SmartStore' }
      ]
    });
  }

  const menu = Menu.buildFromTemplate(template);
  Menu.setApplicationMenu(menu);
}

module.exports = { createMenu };