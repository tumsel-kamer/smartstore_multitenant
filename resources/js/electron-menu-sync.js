/**
 * Synchronisation du Menu Electron avec les Permissions Laravel
 * À inclure dans votre layout principal (app.blade.php)
 * @author BANG NTEME Jean-Baptiste
 * @version 1.0.0
 */

(function() {
    'use strict';
    
    // Vérifier si on est dans Electron
    if (!window.electron || !window.electron.updateMenuPermissions) {
        console.log('🚫 Non-Electron : Menu sync désactivé');
        return;
    }
    
    console.log('🔄 Initialisation de la synchronisation du menu Electron...');
    
    /**
     * Récupère les permissions depuis Laravel et met à jour le menu
     */
    async function syncMenuPermissions() {
        try {
            console.log('📡 Récupération des permissions depuis Laravel...');
            
            const response = await fetch('/api/v1/menu/permissions', {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const data = await response.json();
            
            console.log('✅ Permissions reçues:', {
                permissions: data.permissions?.length || 0,
                roles: data.roles?.length || 0
            });
            
            // Mettre à jour le menu Electron
            window.electron.updateMenuPermissions(
                data.permissions || [],
                data.roles || []
            );
            
            console.log('✅ Menu Electron mis à jour avec succès');
            
        } catch (error) {
            console.error('❌ Erreur lors de la synchronisation du menu:', error);
            
            // En cas d'erreur, créer un menu vide (tout désactivé)
            window.electron.updateMenuPermissions([], []);
        }
    }
    
    // Synchroniser au chargement de la page
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncMenuPermissions);
    } else {
        syncMenuPermissions();
    }
    
    // Écouter les événements de rafraîchissement du menu
    window.electron.on('menu-action', (action) => {
        console.log('🎬 Action menu reçue:', action);
        
        if (action === 'refresh-menu') {
            console.log('🔄 Rafraîchissement du menu demandé');
            syncMenuPermissions();
        }
    });
    
    // Exposer la fonction globalement pour debug
    window.syncElectronMenu = syncMenuPermissions;
    
    console.log('✅ Synchronisation du menu Electron configurée');
    console.log('💡 Pour forcer un refresh: window.syncElectronMenu()');
    
})();