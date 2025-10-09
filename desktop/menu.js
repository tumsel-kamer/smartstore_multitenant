/**
 * Menu electron (frontend) principal pour SmartStore - Version Corrigée
 * @author BANG NTEME Jean-Baptiste
 * @version 1.1.0
 */

const { app, Menu, shell, dialog } = require('electron');

/**
 * Crée et met à jour le menu de l'application.
 * @param {BrowserWindow} mainWindow La fenêtre principale de l'application.
 * @param {Function} debugLog Une fonction pour logger les messages de debug.
 * @param {string[]} userPermissions Un tableau des permissions de l'utilisateur actuel.
 */
function createMenu(mainWindow, debugLog, userPermissions = []) {
  const isMac = process.platform === 'darwin';
  
  debugLog('\n=== CRÉATION DU MENU ===');
  debugLog(`Permissions reçues: ${userPermissions.length > 0 ? userPermissions.join(', ') : 'Aucune (utilisateur non connecté ou erreur)'}`);

  // Fonction utilitaire pour vérifier une permission
  const can = (permission) => userPermissions.includes(permission);

  /**
   * Fonction utilitaire pour construire dynamiquement les menus.
   * Elle filtre les éléments (y compris les séparateurs inutiles)
   * et ne retourne que les éléments visibles.
   * @param {Array} menuItems - Le modèle d'éléments de menu.
   * @returns {Array} - Un tableau filtré d'éléments de menu.
   */
  const buildMenuTemplate = (menuItems) => {
    // 1. Filtrer les éléments qui n'ont pas la permission
    const visibleItems = menuItems.filter(item => item.visible !== false);

    // 2. Nettoyer les séparateurs consécutifs ou en début/fin de liste
    return visibleItems.filter((item, index, arr) => {
      const isSeparator = item.type === 'separator';
      const nextIsSeparator = arr[index + 1] && arr[index + 1].type === 'separator';
      return !(isSeparator && (index === 0 || index === arr.length - 1 || nextIsSeparator));
    });
  };

  // Le modèle de menu est maintenant une fonction qui utilise les permissions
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
          permission: 'importer-donnees', // Permission requise
          enabled: can('importer-donnees'), // Grisé si la permission est manquante
          click: () => {
            mainWindow.webContents.send('menu-action', 'import-customers');
          }
        },
        {
          // On ne montre le sous-menu "Exporter" que si au moins un de ses enfants est visible
          visible: can('exporter-donnees'),
          label: 'Exporter',
          submenu: buildMenuTemplate([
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
          ])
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
          permission: 'creer-ventes',
          enabled: can('creer-ventes'),
          accelerator: 'CmdOrCtrl+Shift+V',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-sale');
          }
        },
        {
          label: 'Nouvelle commande',
          permission: 'creer-commandes',
          enabled: can('creer-commandes'),
          accelerator: 'CmdOrCtrl+Shift+O',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-order');
          }
        },
        { type: 'separator' },
        {
          label: 'Liste des ventes',
          permission: 'voir-ventes',
          enabled: can('voir-ventes'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'sales-list');
          }
        },
        {
          label: 'Liste des commandes',
          permission: 'voir-commandes',
          enabled: can('voir-commandes'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'orders-list');
          }
        },
        { type: 'separator' },
        {
          label: 'Retours de ventes',
          permission: 'gerer-retours',
          enabled: can('gerer-retours'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'sales-returns');
          }
        },
        {
          label: 'Retours de commandes',
          permission: 'gerer-retours',
          enabled: can('gerer-retours'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'orders-returns');
          }
        },
        { type: 'separator' },
        {
          label: 'Devis/Proformas',
          permission: 'gerer-devis',
          enabled: can('gerer-devis'),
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
          permission: 'creer-produits',
          enabled: can('creer-produits'),
          accelerator: 'CmdOrCtrl+Shift+P',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-product');
          }
        },
        {
          label: 'Catalogue produits',
          permission: 'voir-produits',
          enabled: can('voir-produits'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'products-catalog');
          }
        },
        {
          label: 'Catégories',
          permission: 'gerer-categories',
          enabled: can('gerer-categories'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'categories');
          }
        },
        {
          label: 'Produits archivés',
          permission: 'gerer-produits-archives',
          enabled: can('gerer-produits-archives'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'products-trashed');
          }
        },
        { type: 'separator' },
        {
          label: 'Ajustements d\'inventaire',
          permission: 'gerer-inventaire',
          enabled: can('gerer-inventaire'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'inventory-adjustments');
          }
        },
        { type: 'separator' },
        {
          label: 'Nouveau client',
          permission: 'creer-clients',
          enabled: can('creer-clients'),
          accelerator: 'CmdOrCtrl+Shift+N',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-customer');
          }
        },
        {
          label: 'Liste des clients',
          permission: 'voir-clients',
          enabled: can('voir-clients'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'customers-list');
          }
        },
        {
          label: 'Groupes de clients',
          permission: 'gerer-groupes-clients',
          enabled: can('gerer-groupes-clients'),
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
          permission: 'voir-dashboard-financier',
          enabled: can('voir-dashboard-financier'),
          accelerator: 'Ctrl+Shift+F',
          click: () => {
            mainWindow.webContents.send('menu-action', 'financial-dashboard');
          }
        },
        { type: 'separator' },
        {
          label: 'Créances',
          // Le sous-menu "Créances" ne s'affiche que si l'utilisateur a la permission
          visible: can('gerer-creances'),
          submenu: buildMenuTemplate([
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
          ])
        },
        { type: 'separator' },
        {
          label: 'Banque',
          // Le sous-menu "Banque" ne s'affiche que si l'utilisateur a la permission
          visible: can('gerer-banque'),
          submenu: buildMenuTemplate([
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
          ])
        },
        { type: 'separator' },
        {
          label: 'Dépenses',
          permission: 'gerer-depenses',
          enabled: can('gerer-depenses'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'expenses');
          }
        },
        {
          label: 'Catégories de dépenses',
          permission: 'gerer-depenses',
          enabled: can('gerer-depenses'),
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
          permission: 'voir-rapports',
          enabled: can('voir-rapports'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'reports-index');
          }
        },
        { type: 'separator' },
        {
          label: 'Rapports de ventes',
          // Le sous-menu "Rapports de ventes" ne s'affiche que si l'utilisateur a la permission
          visible: can('voir-rapports-ventes'),
          submenu: buildMenuTemplate([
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
          ])
        },
        {
          label: 'Produits les plus vendus',
          permission: 'voir-rapports-produits',
          enabled: can('voir-rapports-produits'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'products-bestsellers');
          }
        },
        {
          label: 'Meilleurs clients',
          permission: 'voir-rapports-clients',
          enabled: can('voir-rapports-clients'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'customers-top');
          }
        },
        { type: 'separator' },
        {
          label: 'Rapports de dépenses',
          // Le sous-menu "Rapports de dépenses" ne s'affiche que si l'utilisateur a la permission
          visible: can('voir-rapports-depenses'),
          submenu: buildMenuTemplate([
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
          ])
        }
      ]
    },

    // Menu Administration
    {
      label: 'Administration',
      submenu: [
        {
          label: 'Gestion des utilisateurs',
          permission: 'gerer-utilisateurs-systeme',
          enabled: can('gerer-utilisateurs-systeme'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'users-management');
          }
        },
        {
          label: 'Rôles et permissions',
          permission: 'gerer-roles-permissions',
          enabled: can('gerer-roles-permissions'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'roles-management');
          }
        },
        { type: 'separator' },
        {
          label: 'Paramètres généraux',
          permission: 'gerer-parametres-generaux',
          enabled: can('gerer-parametres-generaux'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'settings');
          }
        },
        {
          label: 'Sauvegarde & Restauration',
          permission: 'gerer-sauvegardes',
          enabled: can('gerer-sauvegardes'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'backup-restore');
          }
        },
        { type: 'separator' },
        {
          label: 'Vider le cache',
          permission: 'vider-cache-systeme',
          enabled: can('vider-cache-systeme'),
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

  // On utilise notre nouvelle fonction pour construire le menu final
  // en filtrant tous les éléments qui ont `visible: false`
  const finalTemplate = template.map(topLevelMenu => {
    if (topLevelMenu.submenu) {
      topLevelMenu.submenu = buildMenuTemplate(topLevelMenu.submenu);
    }
    return topLevelMenu;
  }).filter(topLevelMenu => !topLevelMenu.submenu || topLevelMenu.submenu.length > 0);

  const menu = Menu.buildFromTemplate(finalTemplate);
  Menu.setApplicationMenu(menu);
  
  debugLog('Menu créé/mis à jour avec succès');
}

module.exports = { createMenu };