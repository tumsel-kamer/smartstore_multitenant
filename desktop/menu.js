/**
 * Menu Electron pour SmartStore - Version Complète Corrigée
 * @author BANG NTEME Jean-Baptiste
 * @version 2.0.0
 */

const { app, Menu, shell } = require('electron');

/**
 * Crée et met à jour le menu de l'application.
 * @param {BrowserWindow} mainWindow La fenêtre principale de l'application.
 * @param {Function} debugLog Une fonction pour logger les messages de debug.
 * @param {string[]} userPermissions Un tableau des permissions de l'utilisateur actuel.
 * @param {string[]} userRoles Un tableau des rôles de l'utilisateur actuel.
 */
function createMenu(mainWindow, debugLog, userPermissions = [], userRoles = []) {
  const isMac = process.platform === 'darwin';
  
  debugLog('\n=== CRÉATION/MISE À JOUR DU MENU ===');
  debugLog(`📋 Permissions (${userPermissions.length}): ${userPermissions.join(', ') || 'Aucune'}`);
  debugLog(`👥 Rôles (${userRoles.length}): ${userRoles.join(', ') || 'Aucun'}`);

  // ✅ Fonction utilitaire pour vérifier une permission
  const can = (permission) => {
    // Super-admin a accès à tout
    if (userRoles.includes('super-admin')) {
      return true;
    }
    // Vérifier la permission
    const hasIt = userPermissions.includes(permission);
    if (!hasIt) {
      debugLog(`⛔ Permission manquante: ${permission}`);
    }
    return hasIt;
  };

  // ✅ Fonction pour vérifier plusieurs permissions (OU logique)
  const canAny = (permissions) => {
    if (userRoles.includes('super-admin')) {
      return true;
    }
    return permissions.some(p => userPermissions.includes(p));
  };

  /**
   * Fonction utilitaire pour construire dynamiquement les menus.
   */
  const buildMenuTemplate = (menuItems) => {
    // Filtrer les éléments invisibles
    const visibleItems = menuItems.filter(item => item.visible !== false);

    // Nettoyer les séparateurs consécutifs ou en début/fin
    return visibleItems.filter((item, index, arr) => {
      const isSeparator = item.type === 'separator';
      const nextIsSeparator = arr[index + 1] && arr[index + 1].type === 'separator';
      return !(isSeparator && (index === 0 || index === arr.length - 1 || nextIsSeparator));
    });
  };

  const template = [
    // ========================================
    // MENU FICHIER
    // ========================================
    {
      label: 'Fichier',
      submenu: buildMenuTemplate([
        {
          label: 'Tableau de bord',
          accelerator: 'CmdOrCtrl+D',
          visible: true,
          enabled: true,
          click: () => {
            mainWindow.webContents.send('menu-action', 'dashboard');
          }
        },
        { type: 'separator' },
        {
          label: 'Importer des clients',
          visible: can('importer-donnees'),
          enabled: can('importer-donnees'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'import-customers');
          }
        },
        {
          label: 'Exporter',
          visible: can('exporter-donnees'),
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
          visible: true,
          enabled: true,
          click: () => {
            mainWindow.webContents.send('menu-action', 'save');
          }
        },
        { type: 'separator' },
        {
          label: 'Paramètres',
          accelerator: 'CmdOrCtrl+,',
          visible: true,
          enabled: true,
          click: () => {
            mainWindow.webContents.send('menu-action', 'settings');
          }
        },
        { type: 'separator' },
        isMac ? { role: 'close', label: 'Fermer' } : { role: 'quit', label: 'Quitter' }
      ])
    },

    // ========================================
    // MENU VENTES & COMMANDES
    // ========================================
    {
      label: 'Ventes & Commandes',
      submenu: buildMenuTemplate([
        {
          label: 'Nouvelle vente',
          visible: can('creer-ventes'),
          enabled: can('creer-ventes'),
          accelerator: 'CmdOrCtrl+Shift+V',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-sale');
          }
        },
        {
          label: 'Nouvelle commande',
          visible: can('creer-commandes'),
          enabled: can('creer-commandes'),
          accelerator: 'CmdOrCtrl+Shift+O',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-order');
          }
        },
        { type: 'separator' },
        {
          label: 'Liste des ventes',
          visible: can('voir-ventes'),
          enabled: can('voir-ventes'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'sales-list');
          }
        },
        {
          label: 'Liste des commandes',
          visible: can('voir-commandes'),
          enabled: can('voir-commandes'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'orders-list');
          }
        },
        { type: 'separator' },
        {
          label: 'Retours de ventes',
          visible: can('gerer-retours'),
          enabled: can('gerer-retours'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'sales-returns');
          }
        },
        {
          label: 'Retours de commandes',
          visible: can('gerer-retours'),
          enabled: can('gerer-retours'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'orders-returns');
          }
        },
        { type: 'separator' },
        {
          label: 'Devis/Proformas',
          visible: can('gerer-devis'),
          enabled: can('gerer-devis'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'quotes');
          }
        }
      ])
    },

    // ========================================
    // MENU PRODUITS & CLIENTS
    // ========================================
    {
      label: 'Produits & Clients',
      submenu: buildMenuTemplate([
        {
          label: 'Nouveau produit',
          visible: can('creer-produits'),
          enabled: can('creer-produits'),
          accelerator: 'CmdOrCtrl+Shift+P',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-product');
          }
        },
        {
          label: 'Catalogue produits',
          visible: can('voir-produits'),
          enabled: can('voir-produits'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'products-catalog');
          }
        },
        {
          label: 'Catégories',
          visible: can('gerer-categories'),
          enabled: can('gerer-categories'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'categories');
          }
        },
        {
          label: 'Produits archivés',
          visible: can('gerer-produits-archives'),
          enabled: can('gerer-produits-archives'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'products-trashed');
          }
        },
        { type: 'separator' },
        {
          label: 'Ajustements d\'inventaire',
          visible: can('gerer-inventaire'),
          enabled: can('gerer-inventaire'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'inventory-adjustments');
          }
        },
        { type: 'separator' },
        {
          label: 'Nouveau client',
          visible: can('creer-clients'),
          enabled: can('creer-clients'),
          accelerator: 'CmdOrCtrl+Shift+N',
          click: () => {
            mainWindow.webContents.send('menu-action', 'new-customer');
          }
        },
        {
          label: 'Liste des clients',
          visible: can('voir-clients'),
          enabled: can('voir-clients'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'customers-list');
          }
        },
        {
          label: 'Groupes de clients',
          visible: can('gerer-groupes-clients'),
          enabled: can('gerer-groupes-clients'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'customer-groups');
          }
        }
      ])
    },

    // ========================================
    // MENU FINANCES
    // ========================================
    {
      label: 'Finances',
      submenu: buildMenuTemplate([
        {
          label: 'Tableau de bord financier',
          visible: can('voir-dashboard-financier'),
          enabled: can('voir-dashboard-financier'),
          accelerator: 'Ctrl+Shift+F',
          click: () => {
            mainWindow.webContents.send('menu-action', 'financial-dashboard');
          }
        },
        { type: 'separator' },
        {
          label: 'Créances',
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
            }
          ])
        },
        { type: 'separator' },
        {
          label: 'Banque',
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
          visible: can('gerer-depenses'),
          enabled: can('gerer-depenses'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'expenses');
          }
        },
        {
          label: 'Catégories de dépenses',
          visible: can('gerer-depenses'),
          enabled: can('gerer-depenses'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'expense-categories');
          }
        }
      ])
    },

    // ========================================
    // MENU RAPPORTS
    // ========================================
    {
      label: 'Rapports & Analyses',
      submenu: buildMenuTemplate([
        {
          label: 'Tous les rapports',
          visible: can('voir-rapports'),
          enabled: can('voir-rapports'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'reports-index');
          }
        },
        { type: 'separator' },
        {
          label: 'Rapports de ventes',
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
          visible: can('voir-rapports-produits'),
          enabled: can('voir-rapports-produits'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'products-bestsellers');
          }
        },
        {
          label: 'Meilleurs clients',
          visible: can('voir-rapports-clients'),
          enabled: can('voir-rapports-clients'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'customers-top');
          }
        },
        { type: 'separator' },
        {
          label: 'Rapports de dépenses',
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
      ])
    },

    // ========================================
    // MENU ADMINISTRATION
    // ========================================
    {
      label: 'Administration',
      submenu: buildMenuTemplate([
        {
          label: 'Gestion des utilisateurs',
          visible: can('gerer-utilisateurs-systeme'),
          enabled: can('gerer-utilisateurs-systeme'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'users-management');
          }
        },
        {
          label: 'Rôles et permissions',
          visible: can('gerer-roles-permissions'),
          enabled: can('gerer-roles-permissions'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'roles-management');
          }
        },
        { type: 'separator' },
        {
          label: 'Paramètres généraux',
          visible: can('gerer-parametres-generaux'),
          enabled: can('gerer-parametres-generaux'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'settings');
          }
        },
        {
          label: 'Sauvegarde & Restauration',
          visible: can('gerer-sauvegardes'),
          enabled: can('gerer-sauvegardes'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'backup-restore');
          }
        },
        { type: 'separator' },
        {
          label: 'Vider le cache',
          visible: can('vider-cache-systeme'),
          enabled: can('vider-cache-systeme'),
          click: () => {
            mainWindow.webContents.send('menu-action', 'clear-cache');
          }
        }
      ])
    },

    // ========================================
    // MENU OUTILS
    // ========================================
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
          label: 'Rafraîchir le menu',
          click: () => {
            mainWindow.webContents.send('menu-action', 'refresh-menu');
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

    // ========================================
    // MENU AIDE
    // ========================================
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

  // Construire le menu final en filtrant les éléments invisibles
  const finalTemplate = template.map(topLevelMenu => {
    if (topLevelMenu.submenu) {
      topLevelMenu.submenu = buildMenuTemplate(topLevelMenu.submenu);
    }
    return topLevelMenu;
  }).filter(topLevelMenu => !topLevelMenu.submenu || topLevelMenu.submenu.length > 0);

  const menu = Menu.buildFromTemplate(finalTemplate);
  Menu.setApplicationMenu(menu);
  
  debugLog('✅ Menu créé/mis à jour avec succès');
  debugLog(`📊 Statistiques du menu:`);
  debugLog(`   - Menus de niveau supérieur: ${finalTemplate.length}`);
  debugLog(`   - Total d'éléments visibles: ${finalTemplate.reduce((acc, m) => acc + (m.submenu ? m.submenu.length : 0), 0)}`);
}

module.exports = { createMenu };