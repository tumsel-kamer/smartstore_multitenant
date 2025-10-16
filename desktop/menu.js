/**
 * Menu Electron - Version avec visibilité maximale
 * Les menus sont toujours visibles mais grisés si pas de permission
 * @version 2.2.0 - FIX: Sous-menus activés correctement
 */

const { app, Menu, shell } = require('electron');

function createMenu(mainWindow, debugLog, userPermissions = [], userRoles = []) {
  // ===== DÉBUT DE LA MODIFICATION POUR LE DÉBOGAGE =====
  // Pour forcer l'activation de tous les menus, mettre la variable suivante à `true`
  const DEBUG_FORCE_ALL_PERMISSIONS = false; // 🔴 IMPORTANT : Désactiver en production
  const isMac = process.platform === 'darwin';
  
  debugLog('\n=== CRÉATION/MISE À JOUR DU MENU ===');
  debugLog(`📋 Permissions (${userPermissions.length}): ${userPermissions.join(', ') || 'Aucune'}`);
  debugLog(`👥 Rôles (${userRoles.length}): ${userRoles.join(', ') || 'Aucun'}`);

  // Vérification super-admin
  const isSuperAdmin = userRoles.includes('super-admin') || DEBUG_FORCE_ALL_PERMISSIONS;
  debugLog(`🔐 Super-admin: ${isSuperAdmin ? 'OUI' : 'NON'}`);

  const can = (permission) => {
    if (isSuperAdmin || DEBUG_FORCE_ALL_PERMISSIONS) return true;
    return userPermissions.includes(permission);
  };

  // ✅ CORRECTION: Fonction récursive qui traite aussi les sous-menus
  const buildMenuTemplate = (menuItems) => {
    return menuItems.map(item => {
      // Si l'item a des sous-menus, les traiter récursivement
      if (item.submenu && Array.isArray(item.submenu)) {
        return {
          ...item,
          submenu: buildMenuTemplate(item.submenu) // ✅ Appel récursif
        };
      }
      
      // Retourner l'item tel quel
      return item;
    }).filter((item, index, arr) => {
      // Nettoyer les séparateurs inutiles
      const isSeparator = item.type === 'separator';
      const nextIsSeparator = arr[index + 1] && arr[index + 1].type === 'separator';
      return !(isSeparator && (index === 0 || index === arr.length - 1 || nextIsSeparator));
    });
  };

  const template = [
    // MENU FICHIER
    {
      label: 'Fichier',
      submenu: buildMenuTemplate([
        {
          label: 'Tableau de bord',
          accelerator: 'CmdOrCtrl+D',
          enabled: true,
          click: () => mainWindow.webContents.send('menu-action', 'dashboard')
        },
        { type: 'separator' },
        {
          label: 'Importer',
          enabled: can('importer-donnees'),
          submenu: [
            {
              label: 'Importer clients',
              enabled: can('importer-donnees'),
              click: () => mainWindow.webContents.send('menu-action', 'import-customers')
            },
            {
              label: 'Importer produits',
              enabled: can('importer-donnees'),
              click: () => mainWindow.webContents.send('menu-action', 'import-products')
            }
          ]
        },
        {
          label: 'Exporter',
          enabled: can('exporter-donnees'),
          submenu: [
            {
              label: 'Excel',
              enabled: can('exporter-donnees'),
              submenu: [
                {
                  label: 'Ventes',
                  enabled: can('exporter-donnees'),
                  click: () => mainWindow.webContents.send('menu-action', 'export-sales-excel')
                },
                {
                  label: 'Clients',
                  enabled: can('exporter-donnees'),
                  click: () => mainWindow.webContents.send('menu-action', 'export-customers-excel')
                },
                {
                  label: 'Produits',
                  enabled: can('exporter-donnees'),
                  click: () => mainWindow.webContents.send('menu-action', 'export-products-excel')
                },
                {
                  label: 'Inventaire',
                  enabled: can('exporter-donnees'),
                  click: () => mainWindow.webContents.send('menu-action', 'export-inventory-excel')
                },
                {
                  label: 'Dépenses',
                  enabled: can('exporter-donnees'),
                  click: () => mainWindow.webContents.send('menu-action', 'export-expenses-excel')
                },
                {
                  label: 'Commandes',
                  enabled: can('exporter-donnees'),
                  click: () => mainWindow.webContents.send('menu-action', 'export-orders-excel')
                },
                {
                  label: 'Devis',
                  enabled: can('exporter-donnees'),
                  click: () => mainWindow.webContents.send('menu-action', 'export-quotes-excel')
                },
                {
                  label: 'Créances',
                  enabled: can('exporter-donnees'),
                  click: () => mainWindow.webContents.send('menu-action', 'export-receivables-excel')
                }
              ]
            },
            { type: 'separator' },
            {
              label: 'PDF',
              enabled: can('exporter-donnees'),
              submenu: [
                {
                  label: 'Rapport complet',
                  enabled: can('exporter-donnees'),
                  click: () => mainWindow.webContents.send('menu-action', 'export-reports-pdf')
                },
                {
                  label: 'Ventes du mois',
                  enabled: can('exporter-donnees'),
                  click: () => mainWindow.webContents.send('menu-action', 'export-sales-pdf')
                }
              ]
            }
          ]
        },
        { type: 'separator' },
        {
          label: 'Sauvegarder',
          accelerator: 'CmdOrCtrl+S',
          enabled: true,
          click: () => mainWindow.webContents.send('menu-action', 'save')
        },
        { type: 'separator' },
        {
          label: 'Paramètres',
          accelerator: 'CmdOrCtrl+,',
          enabled: true,
          click: () => mainWindow.webContents.send('menu-action', 'settings')
        },
        { type: 'separator' },
        isMac ? { role: 'close' } : { role: 'quit' }
      ])
    },

    // MENU VENTES & COMMANDES
    {
      label: 'Ventes & Commandes',
      submenu: buildMenuTemplate([
        {
          label: 'Nouvelle vente',
          enabled: can('creer-ventes'),
          accelerator: 'CmdOrCtrl+Shift+V',
          click: () => mainWindow.webContents.send('menu-action', 'new-sale')
        },
        {
          label: 'Nouvelle commande',
          enabled: can('creer-commandes'),
          accelerator: 'CmdOrCtrl+Shift+O',
          click: () => mainWindow.webContents.send('menu-action', 'new-order')
        },
        { type: 'separator' },
        {
          label: 'Liste des ventes',
          enabled: can('voir-ventes'),
          click: () => mainWindow.webContents.send('menu-action', 'sales-list')
        },
        {
          label: 'Liste des commandes',
          enabled: can('voir-commandes'),
          click: () => mainWindow.webContents.send('menu-action', 'orders-list')
        },
        { type: 'separator' },
        {
          label: 'Retours de ventes',
          enabled: can('gerer-retours'),
          click: () => mainWindow.webContents.send('menu-action', 'sales-returns')
        },
        {
          label: 'Retours de commandes',
          enabled: can('gerer-retours'),
          click: () => mainWindow.webContents.send('menu-action', 'orders-returns')
        },
        { type: 'separator' },
        {
          label: 'Devis/Proformas',
          enabled: can('gerer-devis'),
          click: () => mainWindow.webContents.send('menu-action', 'quotes')
        }
      ])
    },

    // MENU PRODUITS & CLIENTS
    {
      label: 'Produits & Clients',
      submenu: buildMenuTemplate([
        {
          label: 'Nouveau produit',
          enabled: can('creer-produits'),
          accelerator: 'CmdOrCtrl+Shift+P',
          click: () => mainWindow.webContents.send('menu-action', 'new-product')
        },
        {
          label: 'Catalogue produits',
          enabled: can('voir-produits'),
          click: () => mainWindow.webContents.send('menu-action', 'products-catalog')
        },
        {
          label: 'Catégories',
          enabled: can('gerer-categories'),
          click: () => mainWindow.webContents.send('menu-action', 'categories')
        },
        {
          label: 'Produits archivés',
          enabled: can('gerer-produits-archives'),
          click: () => mainWindow.webContents.send('menu-action', 'products-trashed')
        },
        { type: 'separator' },
        {
          label: 'Ajustements d\'inventaire',
          enabled: can('gerer-inventaire'),
          click: () => mainWindow.webContents.send('menu-action', 'inventory-adjustments')
        },
        { type: 'separator' },
        {
          label: 'Nouveau client',
          enabled: can('creer-clients'),
          accelerator: 'CmdOrCtrl+Shift+N',
          click: () => mainWindow.webContents.send('menu-action', 'new-customer')
        },
        {
          label: 'Liste des clients',
          enabled: can('voir-clients'),
          click: () => mainWindow.webContents.send('menu-action', 'customers-list')
        },
        {
          label: 'Groupes de clients',
          enabled: can('gerer-groupes-clients'),
          click: () => mainWindow.webContents.send('menu-action', 'customer-groups')
        }
      ])
    },

    // MENU FINANCES
    {
      label: 'Finances',
      submenu: buildMenuTemplate([
        {
          label: 'Tableau de bord financier',
          enabled: can('voir-dashboard-financier'),
          accelerator: 'Ctrl+Shift+F',
          click: () => mainWindow.webContents.send('menu-action', 'financial-dashboard')
        },
        { type: 'separator' },
        {
          label: 'Créances',
          enabled: can('gerer-creances'), // ✅ Parent enabled
          submenu: [
            {
              label: 'Liste des créances',
              enabled: can('gerer-creances'),
              click: () => mainWindow.webContents.send('menu-action', 'receivables-list')
            },
            {
              label: 'Rapports créances',
              enabled: can('gerer-creances'),
              click: () => mainWindow.webContents.send('menu-action', 'receivables-reports')
            }
          ]
        },
        { type: 'separator' },
        {
          label: 'Banque',
          enabled: can('gerer-banque'), // ✅ Parent enabled
          submenu: [
            {
              label: 'Comptes bancaires',
              enabled: can('gerer-banque'),
              click: () => mainWindow.webContents.send('menu-action', 'bank-accounts')
            },
            {
              label: 'Dépôts bancaires',
              enabled: can('gerer-banque'),
              click: () => mainWindow.webContents.send('menu-action', 'bank-deposits')
            },
            {
              label: 'Rapprochement bancaire',
              enabled: can('gerer-banque'),
              click: () => mainWindow.webContents.send('menu-action', 'bank-reconciliation')
            },
            {
              label: 'Rapports bancaires',
              enabled: can('gerer-banque'),
              click: () => mainWindow.webContents.send('menu-action', 'bank-reports')
            }
          ]
        },
        { type: 'separator' },
        {
          label: 'Dépenses',
          enabled: can('gerer-depenses'),
          click: () => mainWindow.webContents.send('menu-action', 'expenses')
        },
        {
          label: 'Catégories de dépenses',
          enabled: can('gerer-depenses'),
          click: () => mainWindow.webContents.send('menu-action', 'expense-categories')
        }
      ])
    },

    // MENU RAPPORTS
    {
      label: 'Rapports & Analyses',
      submenu: buildMenuTemplate([
        {
          label: 'Tous les rapports',
          enabled: can('voir-rapports'),
          click: () => mainWindow.webContents.send('menu-action', 'reports-index')
        },
        { type: 'separator' },
        {
          label: 'Rapports de ventes',
          enabled: can('voir-rapports-ventes'), // ✅ Parent enabled
          submenu: [
            {
              label: 'Ventes quotidiennes',
              enabled: can('voir-rapports-ventes'),
              click: () => mainWindow.webContents.send('menu-action', 'sales-daily')
            },
            {
              label: 'Ventes mensuelles',
              enabled: can('voir-rapports-ventes'),
              click: () => mainWindow.webContents.send('menu-action', 'sales-monthly')
            }
          ]
        },
        {
          label: 'Produits les plus vendus',
          enabled: can('voir-rapports-produits'),
          click: () => mainWindow.webContents.send('menu-action', 'products-bestsellers')
        },
        {
          label: 'Meilleurs clients',
          enabled: can('voir-rapports-clients'),
          click: () => mainWindow.webContents.send('menu-action', 'customers-top')
        },
        { type: 'separator' },
        {
          label: 'Rapports de dépenses',
          enabled: can('voir-rapports-depenses'), // ✅ Parent enabled
          submenu: [
            {
              label: 'Dépenses mensuelles',
              enabled: can('voir-rapports-depenses'),
              click: () => mainWindow.webContents.send('menu-action', 'expenses-monthly')
            },
            {
              label: 'Dépenses annuelles',
              enabled: can('voir-rapports-depenses'),
              click: () => mainWindow.webContents.send('menu-action', 'expenses-yearly')
            },
            {
              label: 'Par catégorie',
              enabled: can('voir-rapports-depenses'),
              click: () => mainWindow.webContents.send('menu-action', 'expenses-by-category')
            }
          ]
        }
      ])
    },

    // MENU ADMINISTRATION
    {
      label: 'Administration',
      submenu: buildMenuTemplate([
        {
          label: 'Gestion des utilisateurs',
          enabled: can('gerer-utilisateurs-systeme'),
          click: () => mainWindow.webContents.send('menu-action', 'users-management')
        },
        {
          label: 'Rôles et permissions',
          enabled: can('gerer-roles-permissions'),
          click: () => mainWindow.webContents.send('menu-action', 'roles-management')
        },
        { type: 'separator' },
        {
          label: 'Paramètres généraux',
          enabled: can('gerer-parametres-generaux'),
          click: () => mainWindow.webContents.send('menu-action', 'settings')
        },
        {
          label: 'Sauvegarde & Restauration',
          enabled: can('gerer-sauvegardes'),
          click: () => mainWindow.webContents.send('menu-action', 'backup-restore')
        },
        { type: 'separator' },
        {
          label: 'Vider le cache',
          enabled: can('vider-cache-systeme'),
          click: () => mainWindow.webContents.send('menu-action', 'clear-cache')
        }
      ])
    },

    // MENU OUTILS (toujours actif)
    {
      label: 'Outils',
      submenu: [
        {
          label: 'Outils de développement',
          accelerator: isMac ? 'Alt+Command+I' : 'Ctrl+Shift+I',
          click: () => mainWindow.webContents.toggleDevTools()
        },
        {
          label: 'Recharger',
          accelerator: 'CmdOrCtrl+R',
          click: () => mainWindow.reload()
        },
        { type: 'separator' },
        {
          label: 'Rafraîchir le menu',
          click: () => mainWindow.webContents.send('menu-action', 'refresh-menu')
        },
        { type: 'separator' },
        {
          label: 'Voir les logs',
          click: () => mainWindow.webContents.send('menu-action', 'view-logs')
        }
      ]
    },

    // MENU AIDE (toujours actif)
    {
      label: 'Aide',
      submenu: [
        {
          label: 'Documentation',
          click: async () => await shell.openExternal('https://votre-site.com/docs')
        },
        {
          label: 'Raccourcis clavier',
          click: () => mainWindow.webContents.send('menu-action', 'keyboard-shortcuts')
        },
        { type: 'separator' },
        {
          label: 'Vérifier les mises à jour',
          click: () => mainWindow.webContents.send('menu-action', 'check-updates')
        },
        { type: 'separator' },
        {
          label: 'À propos de SmartStore',
          click: () => mainWindow.webContents.send('menu-action', 'about')
        }
      ]
    }
  ];

  // Menu macOS
  if (isMac) {
    template.unshift({
      label: app.name,
      submenu: [
        { role: 'about' },
        { type: 'separator' },
        { role: 'services' },
        { type: 'separator' },
        { role: 'hide' },
        { role: 'hideOthers' },
        { role: 'unhide' },
        { type: 'separator' },
        { role: 'quit' }
      ]
    });
  }

  const menu = Menu.buildFromTemplate(template);
  Menu.setApplicationMenu(menu);
  
  debugLog('✅ Menu créé/mis à jour avec succès');
  debugLog(`📊 Total menus: ${template.length}`);
  
  // ✅ AJOUT: Log détaillé pour debug
  debugLog('\n=== DÉTAILS DES PERMISSIONS ===');
  template.forEach(menu => {
    if (menu.submenu) {
      debugLog(`Menu "${menu.label}":`);
      menu.submenu.forEach(item => {
        if (item.label && item.enabled !== undefined) {
          debugLog(`  - ${item.label}: ${item.enabled ? 'ACTIVÉ' : 'DÉSACTIVÉ'}`);
          if (item.submenu) {
            item.submenu.forEach(subitem => {
              if (subitem.label && subitem.enabled !== undefined) {
                debugLog(`    - ${subitem.label}: ${subitem.enabled ? 'ACTIVÉ' : 'DÉSACTIVÉ'}`);
              }
            });
          }
        }
      });
    }
  });
  debugLog('================================\n');
}

module.exports = { createMenu };