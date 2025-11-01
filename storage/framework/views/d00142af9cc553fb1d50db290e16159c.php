<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord
        </h1>
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-primary" onclick="location.reload()">
                <i class="fas fa-sync-alt me-1"></i>Actualiser
            </button>
            <div class="dropdown">
                <button type="button" class="btn btn-primary dropdown-toggle" 
                        id="dropdownMenuOptions" 
                        data-bs-toggle="dropdown" 
                        aria-expanded="false">
                    <i class="fas fa-cog me-1"></i>Options
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuOptions">
                    <li><a class="dropdown-item" href="#" onclick="exportDashboard()">
                        <i class="fas fa-download me-2"></i>Exporter
                    </a></li>
                    <li><a class="dropdown-item" href="#" onclick="filterDashboard()">
                        <i class="fas fa-filter me-2"></i>Filtrer
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#" onclick="printDashboard()">
                        <i class="fas fa-print me-2"></i>Imprimer
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    
    <?php if(isset($isCachedData) && $isCachedData): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Les données du tableau de bord sont en cours de mise à jour. Les informations affichées peuvent ne pas être en temps réel.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    
    <?php if(!empty($alerts)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <?php $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="alert alert-<?php echo e($alert['type']); ?> alert-dismissible fade show mb-2">
                        <i class="<?php echo e($alert['icon']); ?> me-2"></i>
                        <?php echo e($alert['message']); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="row">
        <?php if (isset($component)) { $__componentOriginal457ade557f73eaa008f851091260abe1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal457ade557f73eaa008f851091260abe1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard.stat-card','data' => ['title' => 'Revenu (Mensuel)','value' => $financialStats['monthly_revenue'] ?? 0,'icon' => 'fa-euro-sign','color' => 'primary','isCurrency' => 'true']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dashboard.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Revenu (Mensuel)','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($financialStats['monthly_revenue'] ?? 0),'icon' => 'fa-euro-sign','color' => 'primary','is-currency' => 'true']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal457ade557f73eaa008f851091260abe1)): ?>
<?php $attributes = $__attributesOriginal457ade557f73eaa008f851091260abe1; ?>
<?php unset($__attributesOriginal457ade557f73eaa008f851091260abe1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal457ade557f73eaa008f851091260abe1)): ?>
<?php $component = $__componentOriginal457ade557f73eaa008f851091260abe1; ?>
<?php unset($__componentOriginal457ade557f73eaa008f851091260abe1); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal457ade557f73eaa008f851091260abe1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal457ade557f73eaa008f851091260abe1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard.stat-card','data' => ['title' => 'Revenu (Annuel)','value' => $financialStats['annual_revenue'] ?? 0,'icon' => 'fa-chart-line','color' => 'success','isCurrency' => 'true']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dashboard.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Revenu (Annuel)','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($financialStats['annual_revenue'] ?? 0),'icon' => 'fa-chart-line','color' => 'success','is-currency' => 'true']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal457ade557f73eaa008f851091260abe1)): ?>
<?php $attributes = $__attributesOriginal457ade557f73eaa008f851091260abe1; ?>
<?php unset($__attributesOriginal457ade557f73eaa008f851091260abe1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal457ade557f73eaa008f851091260abe1)): ?>
<?php $component = $__componentOriginal457ade557f73eaa008f851091260abe1; ?>
<?php unset($__componentOriginal457ade557f73eaa008f851091260abe1); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal179d930850cbc0b57567dfb2ba44c92f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal179d930850cbc0b57567dfb2ba44c92f = $attributes; } ?>
<?php $component = App\View\Components\StatCard::resolve(['title' => 'Bénéfice (Mensuel)','value' => $financialStats['monthly_profit'] ?? 0,'icon' => 'fa-money-bill-wave','color' => 'info'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\StatCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['is-currency' => 'true']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal179d930850cbc0b57567dfb2ba44c92f)): ?>
<?php $attributes = $__attributesOriginal179d930850cbc0b57567dfb2ba44c92f; ?>
<?php unset($__attributesOriginal179d930850cbc0b57567dfb2ba44c92f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal179d930850cbc0b57567dfb2ba44c92f)): ?>
<?php $component = $__componentOriginal179d930850cbc0b57567dfb2ba44c92f; ?>
<?php unset($__componentOriginal179d930850cbc0b57567dfb2ba44c92f); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal457ade557f73eaa008f851091260abe1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal457ade557f73eaa008f851091260abe1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard.stat-card','data' => ['title' => 'Clients Totaux','value' => $quickStats['total_customers'] ?? 0,'icon' => 'fa-users','color' => 'warning']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dashboard.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Clients Totaux','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($quickStats['total_customers'] ?? 0),'icon' => 'fa-users','color' => 'warning']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal457ade557f73eaa008f851091260abe1)): ?>
<?php $attributes = $__attributesOriginal457ade557f73eaa008f851091260abe1; ?>
<?php unset($__attributesOriginal457ade557f73eaa008f851091260abe1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal457ade557f73eaa008f851091260abe1)): ?>
<?php $component = $__componentOriginal457ade557f73eaa008f851091260abe1; ?>
<?php unset($__componentOriginal457ade557f73eaa008f851091260abe1); ?>
<?php endif; ?>
    </div>

    
    <div class="row">
        
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-area me-2"></i>Évolution des Ventes (6 derniers mois)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 320px;">
                        <canvas id="salesChart" 
                                data-chart-data="<?php echo e(json_encode($salesChartData ?? ['labels' => [], 'data' => []])); ?>"></canvas>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-xl-4 col-lg-5">
            <?php if (isset($component)) { $__componentOriginal2b347acb55c51495edb633cf3d07d641 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2b347acb55c51495edb633cf3d07d641 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard.quick-stats','data' => ['stats' => $quickStats ?? []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dashboard.quick-stats'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['stats' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($quickStats ?? [])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2b347acb55c51495edb633cf3d07d641)): ?>
<?php $attributes = $__attributesOriginal2b347acb55c51495edb633cf3d07d641; ?>
<?php unset($__attributesOriginal2b347acb55c51495edb633cf3d07d641); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2b347acb55c51495edb633cf3d07d641)): ?>
<?php $component = $__componentOriginal2b347acb55c51495edb633cf3d07d641; ?>
<?php unset($__componentOriginal2b347acb55c51495edb633cf3d07d641); ?>
<?php endif; ?>

            
            <?php if (isset($component)) { $__componentOriginal5bca592398d23eb9b8270d3d32c25077 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5bca592398d23eb9b8270d3d32c25077 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard.quick-actions','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dashboard.quick-actions'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5bca592398d23eb9b8270d3d32c25077)): ?>
<?php $attributes = $__attributesOriginal5bca592398d23eb9b8270d3d32c25077; ?>
<?php unset($__attributesOriginal5bca592398d23eb9b8270d3d32c25077); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5bca592398d23eb9b8270d3d32c25077)): ?>
<?php $component = $__componentOriginal5bca592398d23eb9b8270d3d32c25077; ?>
<?php unset($__componentOriginal5bca592398d23eb9b8270d3d32c25077); ?>
<?php endif; ?>
        </div>
    </div>

    
    <div class="row">
        
        <div class="col-lg-6 mb-4">
            <?php if (isset($component)) { $__componentOriginal060706ea4fcdea6b874d7d2ee9f1551c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal060706ea4fcdea6b874d7d2ee9f1551c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard.recent-activity','data' => ['activities' => $recentActivity ?? []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dashboard.recent-activity'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['activities' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($recentActivity ?? [])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal060706ea4fcdea6b874d7d2ee9f1551c)): ?>
<?php $attributes = $__attributesOriginal060706ea4fcdea6b874d7d2ee9f1551c; ?>
<?php unset($__attributesOriginal060706ea4fcdea6b874d7d2ee9f1551c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal060706ea4fcdea6b874d7d2ee9f1551c)): ?>
<?php $component = $__componentOriginal060706ea4fcdea6b874d7d2ee9f1551c; ?>
<?php unset($__componentOriginal060706ea4fcdea6b874d7d2ee9f1551c); ?>
<?php endif; ?>
        </div>

        
        <div class="col-lg-6 mb-4">
            <?php if (isset($component)) { $__componentOriginaled259cfcc1e7b3384d55e2d643d88b6e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaled259cfcc1e7b3384d55e2d643d88b6e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard.top-selling-products','data' => ['products' => $topSellingProducts ?? []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dashboard.top-selling-products'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['products' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($topSellingProducts ?? [])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaled259cfcc1e7b3384d55e2d643d88b6e)): ?>
<?php $attributes = $__attributesOriginaled259cfcc1e7b3384d55e2d643d88b6e; ?>
<?php unset($__attributesOriginaled259cfcc1e7b3384d55e2d643d88b6e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaled259cfcc1e7b3384d55e2d643d88b6e)): ?>
<?php $component = $__componentOriginaled259cfcc1e7b3384d55e2d643d88b6e; ?>
<?php unset($__componentOriginaled259cfcc1e7b3384d55e2d643d88b6e); ?>
<?php endif; ?>
        </div>
    </div>

    
    <div class="row">
        <div class="col-12">
            <?php if (isset($component)) { $__componentOriginal39ed8adc0670d17e024a8531c47f8ba8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal39ed8adc0670d17e024a8531c47f8ba8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard.recent-orders','data' => ['orders' => $recentOrders ?? []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dashboard.recent-orders'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['orders' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($recentOrders ?? [])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal39ed8adc0670d17e024a8531c47f8ba8)): ?>
<?php $attributes = $__attributesOriginal39ed8adc0670d17e024a8531c47f8ba8; ?>
<?php unset($__attributesOriginal39ed8adc0670d17e024a8531c47f8ba8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal39ed8adc0670d17e024a8531c47f8ba8)): ?>
<?php $component = $__componentOriginal39ed8adc0670d17e024a8531c47f8ba8; ?>
<?php unset($__componentOriginal39ed8adc0670d17e024a8531c47f8ba8); ?>
<?php endif; ?>
        </div>
    </div>
</div>
<!-- À ajouter à la fin de resources/views/dashboard.blade.php, juste avant </body> -->

<!-- SECTION DE TEST DU MENU ELECTRON -->
<div id="menu-debug-panel" style="position: fixed; bottom: 20px; right: 20px; 
     background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);
     max-width: 400px; z-index: 9999; display: none;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h4 style="margin: 0; color: #1F2937;">🔧 Debug Menu Electron</h4>
        <button onclick="document.getElementById('menu-debug-panel').style.display='none'" 
                style="background: none; border: none; font-size: 20px; cursor: pointer;">×</button>
    </div>
    
    <div style="margin-bottom: 10px;">
        <strong>Statut:</strong> <span id="debug-status">❓ Vérification...</span>
    </div>
    
    <div style="margin-bottom: 10px;">
        <strong>Permissions:</strong> <span id="debug-perms-count">0</span>
        <button onclick="showDebugPermissions()" 
                style="margin-left: 10px; padding: 4px 8px; font-size: 12px;">Voir</button>
    </div>
    
    <div style="margin-bottom: 10px;">
        <strong>Rôles:</strong> <span id="debug-roles-count">0</span>
    </div>
    
    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #E5E7EB;">
        <button onclick="forceRefreshMenu()" 
                style="width: 100%; padding: 10px; background: #3B82F6; color: white; 
                       border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
            🔄 Rafraîchir le menu
        </button>
        
        <button onclick="testApiPermissions()" 
                style="width: 100%; padding: 10px; background: #10B981; color: white; 
                       border: none; border-radius: 6px; cursor: pointer; font-weight: 600; margin-top: 10px;">
            🧪 Tester l'API
        </button>
    </div>
    
    <div id="debug-output" style="margin-top: 15px; padding: 10px; background: #F3F4F6; 
         border-radius: 4px; font-size: 12px; max-height: 200px; overflow-y: auto; display: none;">
    </div>
</div>

<!-- Bouton flottant pour ouvrir le panneau de debug -->
<button onclick="document.getElementById('menu-debug-panel').style.display='block'" 
        style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px;
               background: #3B82F6; color: white; border: none; border-radius: 50%;
               box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4); cursor: pointer; font-size: 24px;
               z-index: 9998;">
    🔧
</button>

<script>
// ============================================================================
// SCRIPT DE TEST ET DEBUG POUR LE MENU ELECTRON
// ============================================================================

// Fonction pour afficher les logs dans le panneau
function debugOutput(message, type = 'info') {
    const output = document.getElementById('debug-output');
    output.style.display = 'block';
    
    const colors = {
        success: '#10B981',
        error: '#EF4444',
        info: '#3B82F6',
        warning: '#F59E0B'
    };
    
    const timestamp = new Date().toLocaleTimeString();
    output.innerHTML += `<div style="margin-bottom: 5px; padding: 5px; background: white; border-radius: 3px; border-left: 3px solid ${colors[type]};">
        <strong>[${timestamp}]</strong> ${message}
    </div>`;
    
    output.scrollTop = output.scrollHeight;
}

// Fonction pour forcer le rafraîchissement du menu
async function forceRefreshMenu() {
    debugOutput('🔄 Rafraîchissement du menu...', 'info');
    
    if (typeof window.forceMenuRefresh === 'function') {
        try {
            await window.forceMenuRefresh();
            debugOutput('✅ Menu rafraîchi avec succès', 'success');
            updateDebugStatus();
        } catch (error) {
            debugOutput(`❌ Erreur: ${error.message}`, 'error');
        }
    } else {
        debugOutput('❌ fonction forceMenuRefresh non disponible', 'error');
    }
}

// Fonction pour tester l'API des permissions
async function testApiPermissions() {
    debugOutput('🧪 Test de l\'API /api/v1/user/permissions...', 'info');
    
    try {
        const response = await fetch('/api/v1/user/permissions', {
            credentials: 'include',
            headers: {
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        
        const data = await response.json();
        debugOutput(`✅ API OK - ${data.permissions.length} permissions, ${data.roles.length} rôles`, 'success');
        debugOutput(`👤 Utilisateur: ${data.user.name} (${data.user.email})`, 'info');
        
        updateDebugStatus();
    } catch (error) {
        debugOutput(`❌ Erreur API: ${error.message}`, 'error');
    }
}

// Fonction pour afficher les permissions détaillées
function showDebugPermissions() {
    if (typeof window.debugPermissions === 'function') {
        window.debugPermissions();
        debugOutput('📋 Permissions affichées dans la console', 'info');
    } else {
        debugOutput('❌ fonction debugPermissions non disponible', 'error');
    }
}

// Fonction pour mettre à jour le statut dans le panneau
async function updateDebugStatus() {
    try {
        const response = await fetch('/api/v1/user/permissions', {
            credentials: 'include',
            headers: {
                'Accept': 'application/json'
            }
        });
        
        if (response.ok) {
            const data = await response.json();
            document.getElementById('debug-status').innerHTML = '✅ Connecté';
            document.getElementById('debug-perms-count').textContent = data.permissions.length;
            document.getElementById('debug-roles-count').textContent = data.roles.join(', ');
        } else {
            document.getElementById('debug-status').innerHTML = '❌ Non connecté';
            document.getElementById('debug-perms-count').textContent = '0';
            document.getElementById('debug-roles-count').textContent = 'Aucun';
        }
    } catch (error) {
        document.getElementById('debug-status').innerHTML = '⚠️ Erreur';
        console.error('Erreur update status:', error);
    }
}

// Mettre à jour le statut au chargement
document.addEventListener('DOMContentLoaded', () => {
    updateDebugStatus();
    
    // Rafraîchir automatiquement le menu au chargement du dashboard
    setTimeout(() => {
        if (typeof window.forceMenuRefresh === 'function') {
            console.log('🔄 Auto-refresh du menu au chargement du dashboard');
            window.forceMenuRefresh();
        }
    }, 1000);
});

// Log dans la console pour faciliter le debug
console.log('🔧 Panneau de debug du menu Electron chargé');
console.log('Fonctions disponibles:');
console.log('  - forceRefreshMenu() : Rafraîchir le menu');
console.log('  - testApiPermissions() : Tester l\'API');
console.log('  - window.debugPermissions() : Afficher les permissions');
console.log('  - window.forceMenuRefresh() : Rafraîchir directement');
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Sales Chart
    const salesChartCanvas = document.getElementById('salesChart');
    if (salesChartCanvas) {
        const ctx = salesChartCanvas.getContext('2d');
        let salesChartData;
        
        try {
            salesChartData = JSON.parse(salesChartCanvas.dataset.chartData);
        } catch (e) {
            console.error('Error parsing chart data:', e);
            salesChartData = { labels: [], data: [] };
        }

        if (salesChartData.data && salesChartData.data.length > 0) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: salesChartData.labels,
                    datasets: [{
                        label: "Ventes (<?php echo e(currency_symbol()); ?>)",
                        tension: 0.3,
                        backgroundColor: "rgba(78, 115, 223, 0.05)",
                        borderColor: "rgba(78, 115, 223, 1)",
                        pointRadius: 3,
                        pointBackgroundColor: "rgba(78, 115, 223, 1)",
                        pointBorderColor: "rgba(78, 115, 223, 1)",
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                        pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                        pointHitRadius: 10,
                        pointBorderWidth: 2,
                        data: salesChartData.data,
                        fill: true,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value + ' <?php echo e(currency_symbol()); ?>';
                                }
                            }
                        }
                    }
                }
            });
        }
    }

    // Auto-refresh every 5 minutes
    setInterval(function() {
        location.reload();
    }, 300000);
});
</script>

<script>
// Fonctions pour les actions du menu Options
function exportDashboard() {
    alert('Export en cours de développement...');
    // Vous pouvez implémenter l'export ici (PDF, Excel, etc.)
}

function filterDashboard() {
    alert('Filtres en cours de développement...');
    // Vous pouvez ouvrir une modal de filtres ici
}

function printDashboard() {
    window.print();
}

// S'assurer que Bootstrap est bien initialisé
document.addEventListener('DOMContentLoaded', function () {
    // Initialiser tous les dropdowns Bootstrap
    var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
    var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl);
    });
    
    console.log('✅ Dropdowns Bootstrap initialisés:', dropdownList.length);
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/dashboard/index.blade.php ENDPATH**/ ?>