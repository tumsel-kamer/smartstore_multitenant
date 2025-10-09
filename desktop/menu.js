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
          label: 'Tableau de bord',
          accelerator: 'CmdOrCtrl+D',
          click: () => {
            mainWindow.webContents.send('menu-action', 'dashboard');
          }
        },
        { type: 'separator' },
        {
          label: 'Importer des clients',
          click: () => {
            mainWindow.webContents.send('menu-action', 'import-customers');
          }
        },
        {
          label: 'Exporter',
          submenu: [
            {
              label: 'Exporter rapports (PDF)',
              click: () => {
                mainWindow.webContents.send('menu-action', 'export-reports-pdf');
              }
            },
            {
              label: 'Exporter rapports (Excel)',
              click: () => {
                mainWindow.webContents.send('menu-action', 'export-reports-excel');
              }
            },
            {
              label: 'Exporter clients',
              click: () => {
                mainWindow.webContents.send('menu-action', 'export-customers');
              }
            },
            {
              label: 'Exporter dépenses (Excel)',
              click: () => {
                mainWindow.webContents.send('menu-action', 'export-expenses-excel');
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

    // Menu Ventes & Commandes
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
          accelerator: 'CmdOrCtrl+Shift+O',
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
          label: 'Retours de ventes',
          click: () => {
            mainWindow.webContents.send('menu-action', 'sales-returns');
          }
        },
        {
          label: 'Retours de commandes',
          click: () => {
            mainWindow.webContents.send('menu-action', 'orders-returns');
          }
        },
        { type: 'separator' },
        {
          label: 'Devis/Proformas',
          click: () => {
            mainWindow.webContents.send('menu-action', 'quotes');
          }
        }
      ]
    },

    // Menu Produits & Clients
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
        {
          label: 'Produits archivés',
          click: () => {
            mainWindow.webContents.send('menu-action', 'products-trashed');
          }
        },
        { type: 'separator' },
        {
          label: 'Ajustements d\'inventaire',
          click: () => {
            mainWindow.webContents.send('menu-action', 'inventory-adjustments');
          }
        },
        { type: 'separator' },
        {
          label: 'Nouveau client',
          accelerator: 'CmdOrCtrl+Shift+N',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-customer');
          }
        },
        {
          label: 'Liste des clients',
          click: () => {
            mainWindow.webContents.send('menu-action', 'customers-list');
          }
        },
        {
          label: 'Groupes de clients',
          click: () => {
            mainWindow.webContents.send('menu-action', 'customer-groups');
          }
        }
      ]
    },

    // Menu Finances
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
                mainWindow.webContents.send('menu-action', 'receivables-list');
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
          label: 'Banque',
          submenu: [
            {
              label: 'Comptes bancaires',
              click: () => {
                mainWindow.webContents.send('menu-action', 'bank-accounts');
              }
            },
            {
              label: 'Dépôts bancaires',
              click: () => {
                mainWindow.webContents.send('menu-action', 'bank-deposits');
              }
            },
            {
              label: 'Rapprochement bancaire',
              click: () => {
                mainWindow.webContents.send('menu-action', 'bank-reconciliation');
              }
            },
            {
              label: 'Rapports bancaires',
              click: () => {
                mainWindow.webContents.send('menu-action', 'bank-reports');
              }
            }
          ]
        },
        { type: 'separator' },
        {
          label: 'Dépenses',
          click: () => {
            mainWindow.webContents.send('menu-action', 'expenses');
          }
        },
        {
          label: 'Catégories de dépenses',
          click: () => {
            mainWindow.webContents.send('menu-action', 'expense-categories');
          }
        }
      ]
    },

    // Menu Rapports
    {
      label: 'Rapports & Analyses',
      submenu: [
        {
          label: 'Tous les rapports',
          click: () => {
            mainWindow.webContents.send('menu-action', 'reports-index');
          }
        },
        { type: 'separator' },
        {
          label: 'Rapports de ventes',
          submenu: [
            {
              label: 'Ventes quotidiennes',
              click: () => {
                mainWindow.webContents.send('menu-action', 'sales-daily');
              }
            },
            {
              label: 'Ventes mensuelles',
              click: () => {
                mainWindow.webContents.send('menu-action', 'sales-monthly');
              }
            }
          ]
        },
        {
          label: 'Produits les plus vendus',
          click: () => {
            mainWindow.webContents.send('menu-action', 'products-bestsellers');
          }
        },
        {
          label: 'Meilleurs clients',
          click: () => {
            mainWindow.webContents.send('menu-action', 'customers-top');
          }
        },
        { type: 'separator' },
        {
          label: 'Rapports de dépenses',
          submenu: [
            {
              label: 'Dépenses mensuelles',
              click: () => {
                mainWindow.webContents.send('menu-action', 'expenses-monthly');
              }
            },
            {
              label: 'Dépenses annuelles',
              click: () => {
                mainWindow.webContents.send('menu-action', 'expenses-yearly');
              }
            },
            {
              label: 'Par catégorie',
              click: () => {
                mainWindow.webContents.send('menu-action', 'expenses-by-category');
              }
            }
          ]
        }
      ]
    },

    // Menu Administration
    {
      label: 'Administration',
      submenu: [
        {
          label: 'Gestion des utilisateurs',
          click: () => {
            mainWindow.webContents.send('menu-action', 'users-management');
          }
        },
        {
          label: 'Rôles et permissions',
          click: () => {
            mainWindow.webContents.send('menu-action', 'roles-management');
          }
        },
        { type: 'separator' },
        {
          label: 'Paramètres généraux',
          click: () => {
            mainWindow.webContents.send('menu-action', 'settings');
          }
        },
        {
          label: 'Sauvegarde & Restauration',
          click: () => {
            mainWindow.webContents.send('menu-action', 'backup-restore');
          }
        },
        { type: 'separator' },
        {
          label: 'Vider le cache',
          click: () => {
            mainWindow.webContents.send('menu-action', 'clear-cache');
          }
        }
      ]
    },

    // Menu Outils
    {
      label: 'Outils',
      submenu: [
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
        },
        { type: 'separator' },
        {
          label: 'Voir les logs',
          click: () => {
            mainWindow.webContents.send('menu-action', 'view-logs');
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
  
  debugLog('Menu créé avec succès');
}

module.exports = { createMenu };