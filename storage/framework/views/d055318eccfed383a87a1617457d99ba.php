

<?php $__env->startSection('title', 'Gestion des Sauvegardes'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0">
                <i class="bi bi-database-check"></i> Gestion des Sauvegardes
            </h1>
            <small class="text-muted">Sauvegardez, restaurez ou supprimez vos données.</small>
        </div>
        <div>
            <button id="manual-backup-btn" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Créer une nouvelle sauvegarde
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="bi bi-list-ul"></i> Liste des sauvegardes disponibles
        </div>
        <div class="card-body">
            <div id="loading-backups" class="text-center p-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2">Chargement des sauvegardes...</p>
            </div>
            <div id="backups-list-container" class="d-none">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nom du fichier</th>
                            <th>Date de création</th>
                            <th class="text-end">Taille</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="backups-tbody">
                        <!-- Les sauvegardes seront insérées ici par JavaScript -->
                    </tbody>
                </table>
                <div id="no-backups-message" class="alert alert-info text-center d-none">
                    Aucune sauvegarde trouvée.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Container pour les notifications -->
<div id="notifications-container"></div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loadingEl = document.getElementById('loading-backups');
    const containerEl = document.getElementById('backups-list-container');
    const tbodyEl = document.getElementById('backups-tbody');
    const noBackupsMsg = document.getElementById('no-backups-message');
    const manualBackupBtn = document.getElementById('manual-backup-btn');

    // Vérifier si on est dans Electron
    if (!window.electron) {
        loadingEl.innerHTML = '<div class="alert alert-danger">Cette fonctionnalité est uniquement disponible dans l\'application de bureau.</div>';
        manualBackupBtn.disabled = true;
        return;
    }

    /**
     * Formate une taille en octets en une chaîne de caractères lisible (Ko, Mo, Go...).
     * @param {number} bytes - La taille en octets.
     * @param {number} decimals - Le nombre de décimales à afficher.
     * @returns {string} La taille formatée.
     */
    function formatBytes(bytes, decimals = 2) {
        if (bytes === 0) return '0 Octets';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Octets', 'Ko', 'Mo', 'Go', 'To'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    // Fonction pour charger la liste des sauvegardes
    async function loadBackups() {
        loadingEl.classList.remove('d-none');
        containerEl.classList.add('d-none');
        tbodyEl.innerHTML = '';

        try {
            const backups = await window.electron.invoke('list-backups');
            
            if (backups.length === 0) {
                noBackupsMsg.classList.remove('d-none');
            } else {
                noBackupsMsg.classList.add('d-none');
                backups.forEach(backup => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><i class="bi bi-file-earmark-zip"></i> ${backup.name}</td>
                        <td>${new Date(backup.date).toLocaleString('fr-FR')}</td>
                        <td class="text-end">${formatBytes(backup.size)}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary btn-download" data-filename="${backup.name}" title="Télécharger"><i class="bi bi-download"></i></button>
                            <button class="btn btn-sm btn-outline-success btn-restore ms-1" data-filename="${backup.name}" title="Restaurer"><i class="bi bi-arrow-clockwise"></i></button>
                            <button class="btn btn-sm btn-outline-danger btn-delete" data-filename="${backup.name}" title="Supprimer"><i class="bi bi-trash"></i></button>
                        </td>
                    `;
                    tbodyEl.appendChild(tr);
                });
            }
        } catch (error) {
            showNotification(`Erreur lors du chargement des sauvegardes: ${error.message}`, 'error');
            noBackupsMsg.textContent = 'Erreur de chargement.';
            noBackupsMsg.classList.remove('d-none');
        } finally {
            loadingEl.classList.add('d-none');
            containerEl.classList.remove('d-none');
        }
    }

    // Gestion des clics sur les boutons d'action
    tbodyEl.addEventListener('click', async function(e) {
        const button = e.target.closest('button');
        if (!button) return;

        const filename = button.dataset.filename;

        if (button.classList.contains('btn-restore')) {
            // La confirmation est gérée dans le processus principal d'Electron
            // L'application redémarrera si la restauration réussit.
            const result = await window.electron.invoke('restore-backup-from-file', filename);
            if (!result.success && result.message !== 'Restauration annulée.') {
                showNotification(`Échec de la restauration : ${result.message}`, 'error');
            }
        } else if (button.classList.contains('btn-delete')) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer la sauvegarde "${filename}" ? Cette action est irréversible.`)) {
                const result = await window.electron.invoke('delete-backup', filename);
                showNotification(result.message, result.success ? 'success' : 'error');
                if (result.success) loadBackups(); // Recharger la liste
            }
        } else if (button.classList.contains('btn-download')) {
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            try {
                const result = await window.electron.invoke('download-backup', filename);
                if (result.success) {
                    showNotification(result.message, 'success');
                } else if (result.message !== 'Téléchargement annulé.') {
                    showNotification(result.message, 'error');
                }
            } catch (error) {
                showNotification(`Erreur de téléchargement : ${error.message}`, 'error');
            } finally {
                button.disabled = false;
                button.innerHTML = '<i class="bi bi-download"></i>';
            }
        }
    });

    // Bouton de sauvegarde manuelle
    manualBackupBtn.addEventListener('click', async () => {
        manualBackupBtn.disabled = true;
        manualBackupBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sauvegarde...';
        const result = await window.electron.invoke('backup-database');
        showNotification(result.message, result.success ? 'success' : 'error');
        if (result.success) loadBackups();
        manualBackupBtn.disabled = false;
        manualBackupBtn.innerHTML = '<i class="bi bi-plus-circle"></i> Créer une nouvelle sauvegarde';
    });

    // Chargement initial
    loadBackups();
});

/**
 * Affiche une notification à l'utilisateur.
 * Cette fonction est nécessaire car elle est appelée dans le code ci-dessus.
 */
function showNotification(message, type = 'info') {
    const colorMap = { success: 'success', error: 'danger', warning: 'warning', info: 'info' };
    const bgColor = colorMap[type] || 'info';

    const toastContainer = document.getElementById('notifications-container') || (() => {
        const container = document.createElement('div');
        container.id = 'notifications-container';
        container.className = 'toast-container position-fixed top-0 end-0 p-3'
        document.body.appendChild(container);
        return container;
    })();

    const toastWrapper = document.createElement('div');
    toastWrapper.innerHTML = `<div class="toast align-items-center text-white bg-${bgColor} border-0" role="alert" aria-live="assertive" aria-atomic="true"><div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div></div>`;
    const toastElement = toastWrapper.firstChild;
    toastContainer.appendChild(toastElement);
    const toast = new bootstrap.Toast(toastElement, { delay: 5000 });
    toast.show();
    toastElement.addEventListener('hidden.bs.toast', () => toastElement.remove());
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/settings/backups.blade.php ENDPATH**/ ?>