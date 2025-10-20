<!-- Remplacez TOUT le contenu de votre header.blade.php par ceci -->
<!-- Header Navigation with Enhanced Permission Management -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark" id="main-navbar">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('dashboard') }}">
            @php
                $storeName = env('STORE_NAME', config('app.name', 'BestComputer'));
                $storeLogo = env('STORE_LOGO', env('ACTIVE_STORE_LOGO', 'images/bestcomputer-logo.jpg'));
            @endphp
            
            @if ($storeLogo && file_exists(public_path($storeLogo)))
                <img src="{{ asset($storeLogo) }}" 
                     alt="{{ $storeName }}" 
                     style="max-height: 40px; max-width: 150px; object-fit: contain;" 
                     class="me-2"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                <span style="display: none;">{{ $storeName }}</span>
            @else
                <i class="fas fa-store me-2"></i>
                <span>{{ $storeName }}</span>
            @endif
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                <!-- ==================== 1. FICHIER ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ Route::is('dashboard', 'settings.*') ? 'active' : '' }}" 
                       href="#" 
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="fas fa-file me-2"></i>
                        Accueil
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item {{ Route::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord
                        </a></li>
                        
                        @canAny('importer-donnees', 'exporter-donnees', 'gerer-parametres-generaux')
                        <li><hr class="dropdown-divider"></li>
                        @endcanAny
                        
                        @can('importer-donnees')
                        <li><h6 class="dropdown-header"><i class="fas fa-file-import me-2"></i>Importer</h6></li>
                        <li><a class="dropdown-item" href="{{ route('customers.import') }}">
                            <i class="fas fa-users me-2"></i>Importer clients
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        @endcan
                        
                        @can('exporter-donnees')
                        <li><h6 class="dropdown-header"><i class="fas fa-file-export me-2"></i>Exporter</h6></li>
                        
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#" role="button">
                                <i class="fas fa-file-excel me-2"></i>Excel
                            </a>
                            <ul class="dropdown-menu">
                                @can('voir-ventes')
                                <li><a class="dropdown-item" href="{{ route('sales.index') }}?export=excel">
                                    <i class="fas fa-shopping-cart me-2"></i>Ventes
                                </a></li>
                                @endcan
                                @can('voir-clients')
                                <li><a class="dropdown-item" href="{{ route('customers.export') }}">
                                    <i class="fas fa-users me-2"></i>Clients
                                </a></li>
                                @endcan
                            </ul>
                        </li>
                        
                        <li><hr class="dropdown-divider"></li>
                        @endcan
                        
                        @can('gerer-parametres-generaux')
                        <li><a class="dropdown-item" href="{{ route('settings.index') }}">
                            <i class="fas fa-cog me-2"></i>Paramètres
                        </a></li>
                        @endcan
                    </ul>
                </li>

                <!-- Les autres menus suivent le même pattern... -->
                
            </ul>
            
            <!-- Menu utilisateur -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" 
                       href="#" 
                       id="userDropdown" 
                       role="button" 
                       data-bs-toggle="dropdown" 
                       aria-expanded="false">
                        @include('components.avatar', ['user' => auth()->user(), 'size' => 'sm', 'classes' => 'me-2'])
                        <span>{{ Auth::user()->name ?? 'Guest' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user me-2"></i>Mon Profil
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ================================================================
     CSS COMPLET - Z-INDEX + STYLE
================================================================ -->
<style>
<!-- Remplacez le <style> dans header.blade.php par celui-ci -->
<style>
/* ================================================================
   NAVBAR - POSITION FIXED POUR Ã‰CHAPPER AU CONTENEUR ELECTRON
   ================================================================ */

/* NAVBAR principale */
#main-navbar {
    position: sticky;
    top: 0;
    z-index: 1050 !important;
    box-shadow: 0 2px 4px rgba(0,0,0,.1);
}

/* ================================================================
   DROPDOWNS - POSITION FIXED POUR SORTIR DU CONTENEUR
   ================================================================ */

#main-navbar .dropdown-menu {
    /* Position fixed pour échapper au conteneur Electron */
    position: fixed !important;
    
    /* Z-index très élevé */
    z-index: 9999 !important;
    
    /* Ombre et style */
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.3) !important;
    border: 1px solid rgba(0,0,0,.15);
    
    /* Largeur minimale */
    min-width: 250px;
    
    /* Fond solide */
    background-color: #fff !important;
    
    /* Marge */
    margin-top: 0 !important;
}

#main-navbar .dropdown-menu.show {
    display: block !important;
}

/* ================================================================
   SOUS-MENUS IMBRIQUÉS - AUSSI EN FIXED
   ================================================================ */

.dropdown-submenu {
    position: relative;
}

.dropdown-submenu > .dropdown-menu {
    position: fixed !important;
    z-index: 10000 !important;
    min-width: 200px;
    margin-top: 0;
    margin-left: 0;
}

/* Afficher le sous-menu au survol sur desktop */
@media (min-width: 992px) {
    .dropdown-submenu:hover > .dropdown-menu {
        display: block !important;
    }
    
    .dropdown-menu > .dropdown-submenu > .dropdown-toggle::after {
        transform: rotate(-90deg);
        position: absolute;
        right: 10px;
    }
}

/* ================================================================
   ITEMS
   ================================================================ */

.dropdown-item {
    padding: 0.5rem 1rem;
}

.dropdown-item.active,
.dropdown-item:active {
    background-color: #0d6efd;
    color: white;
}

.dropdown-item:hover {
    background-color: #f8f9fa;
}

.dropdown-header {
    font-weight: 600;
    color: #495057;
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}

/* ================================================================
   CONTENU PRINCIPAL - EN ARRIÃ^RE-PLAN
   ================================================================ */

main,
#main-content,
.container-fluid,
.card,
.chart-container,
canvas {
    position: relative;
    z-index: 1 !important;
}

/* ================================================================
   MOBILE
   ================================================================ */

@media (max-width: 991.98px) {
    #main-navbar .dropdown-menu {
        position: static !important;
        box-shadow: none !important;
        border: none;
        padding-left: 1rem;
        min-width: auto;
    }
    
    .dropdown-submenu > .dropdown-menu {
        position: static !important;
        margin-left: 1rem;
        box-shadow: none;
    }
}

/* ================================================================
   TRANSITIONS
   ================================================================ */

#main-navbar .dropdown-menu {
    animation: fadeIn 0.15s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>


<script>
// ================================================================
// SCRIPT NAVBAR - GESTION POSITION FIXED
// ================================================================
(function() {
    'use strict';
    
    console.log('🚀 Initialisation navbar SmartStore (Fixed Mode)');
    
    // ============================================================
    // FONCTION POUR POSITIONNER UN MENU EN FIXED
    // ============================================================
    function positionDropdownMenu(toggle, menu) {
        const rect = toggle.getBoundingClientRect();
        
        // Position sous le toggle
        menu.style.top = (rect.bottom + window.scrollY) + 'px';
        menu.style.left = rect.left + 'px';
        
        console.log('📐 Menu positionné:', {
            top: menu.style.top,
            left: menu.style.left
        });
    }
    
    // ============================================================
    // FONCTION POUR POSITIONNER UN SOUS-MENU
    // ============================================================
    function positionSubmenu(parentItem, submenu) {
        const rect = parentItem.getBoundingClientRect();
        
        // Position à droite du parent
        submenu.style.top = rect.top + 'px';
        submenu.style.left = (rect.right + 2) + 'px';
        
        console.log('📐 Sous-menu positionné:', {
            top: submenu.style.top,
            left: submenu.style.left
        });
    }
    
    // ============================================================
    // FONCTION PRINCIPALE D'INITIALISATION
    // ============================================================
    function initializeNavbar() {
        console.log('📋 Début initialisation navbar');
        
        // Vérifier Bootstrap
        if (typeof bootstrap === 'undefined') {
            console.error('❌ Bootstrap non chargé, nouvelle tentative...');
            setTimeout(initializeNavbar, 100);
            return;
        }
        
        console.log('✅ Bootstrap détecté');
        
        // ============================================================
        // 1. DROPDOWNS PRINCIPAUX
        // ============================================================
        const dropdownElements = document.querySelectorAll('#main-navbar [data-bs-toggle="dropdown"]');
        console.log(`🎯 ${dropdownElements.length} dropdowns trouvés`);
        
        dropdownElements.forEach((toggle, index) => {
            const menu = toggle.nextElementSibling;
            
            if (!menu || !menu.classList.contains('dropdown-menu')) {
                console.warn(`⚠️ Menu ${index + 1} non trouvé`);
                return;
            }
            
            // Événement d'ouverture
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const isOpen = menu.classList.contains('show');
                
                // Fermer tous les autres menus
                document.querySelectorAll('#main-navbar .dropdown-menu.show').forEach(m => {
                    if (m !== menu) {
                        m.classList.remove('show');
                    }
                });
                
                // Toggle le menu actuel
                if (!isOpen) {
                    // Positionner avant d'afficher
                    positionDropdownMenu(toggle, menu);
                    menu.classList.add('show');
                    toggle.setAttribute('aria-expanded', 'true');
                    console.log('✅ Menu ouvert:', toggle.textContent.trim());
                } else {
                    menu.classList.remove('show');
                    toggle.setAttribute('aria-expanded', 'false');
                    console.log('🚪 Menu fermé');
                }
            });
            
            console.log(`✅ Dropdown ${index + 1} configuré`);
        });
        
        // ============================================================
        // 2. SOUS-MENUS IMBRIQUÉS
        // ============================================================
        const submenus = document.querySelectorAll('#main-navbar .dropdown-submenu');
        console.log(`🔄 ${submenus.length} sous-menus trouvés`);
        
        submenus.forEach((submenu, index) => {
            const toggle = submenu.querySelector('.dropdown-toggle');
            const menu = submenu.querySelector('.dropdown-menu');
            
            if (!toggle || !menu) {
                console.warn(`⚠️ Sous-menu ${index + 1} incomplet`);
                return;
            }
            
            // Desktop: hover
            if (window.innerWidth > 992) {
                submenu.addEventListener('mouseenter', function() {
                    positionSubmenu(submenu, menu);
                    menu.classList.add('show');
                });
                
                submenu.addEventListener('mouseleave', function() {
                    menu.classList.remove('show');
                });
            } else {
                // Mobile: click
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const isOpen = menu.classList.contains('show');
                    if (!isOpen) {
                        positionSubmenu(submenu, menu);
                    }
                    menu.classList.toggle('show');
                });
            }
            
            console.log(`✅ Sous-menu ${index + 1} configuré`);
        });
        
        // ============================================================
        // 3. FERMER AU CLIC EXTÉRIEUR
        // ============================================================
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#main-navbar')) {
                const openMenus = document.querySelectorAll('#main-navbar .dropdown-menu.show');
                if (openMenus.length > 0) {
                    console.log('🚪 Fermeture des menus');
                    openMenus.forEach(menu => {
                        menu.classList.remove('show');
                        const toggle = menu.previousElementSibling;
                        if (toggle) toggle.setAttribute('aria-expanded', 'false');
                    });
                }
            }
        });
        
        // ============================================================
        // 4. REPOSITIONNER AU SCROLL/RESIZE
        // ============================================================
        let scrollTimer;
        window.addEventListener('scroll', function() {
            clearTimeout(scrollTimer);
            scrollTimer = setTimeout(() => {
                // Fermer les menus au scroll
                document.querySelectorAll('#main-navbar .dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                });
            }, 100);
        }, true);
        
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                document.querySelectorAll('#main-navbar .dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                });
            }, 250);
        });
        
        // ============================================================
        // DIAGNOSTIC
        // ============================================================
        console.log('=== DIAGNOSTIC NAVBAR ===');
        console.log('✓ Bootstrap:', typeof bootstrap);
        console.log('✓ Dropdowns:', dropdownElements.length);
        console.log('✓ Sous-menus:', submenus.length);
        console.log('========================');
    }
    
    // ============================================================
    // DÉMARRAGE
    // ============================================================
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeNavbar);
    } else {
        setTimeout(initializeNavbar, 100);
    }
    
})();
</script>


