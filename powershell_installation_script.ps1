###############################################################################
# Script d'installation de la synchronisation Menu Web/Electron
# SmartStore v2.0 - Version PowerShell pour Windows
# Auteur: BANG NTEME Jean-Baptiste
###############################################################################

# Définir l'encodage UTF-8
[Console]::OutputEncoding = [System.Text.Encoding]::UTF8

# Couleurs pour l'affichage
function Write-Success {
    param([string]$Message)
    Write-Host "✅ $Message" -ForegroundColor Green
}

function Write-Error {
    param([string]$Message)
    Write-Host "❌ $Message" -ForegroundColor Red
}

function Write-Warning {
    param([string]$Message)
    Write-Host "⚠️  $Message" -ForegroundColor Yellow
}

function Write-Info {
    param([string]$Message)
    Write-Host "ℹ️  $Message" -ForegroundColor Cyan
}

function Write-Header {
    param([string]$Title)
    Write-Host ""
    Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
    Write-Host "║  $Title" -ForegroundColor Cyan
    Write-Host "╚════════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
    Write-Host ""
}

# Vérification des prérequis
function Test-Prerequisites {
    Write-Header "VÉRIFICATION DES PRÉREQUIS"
    
    # Vérifier PHP
    try {
        $phpVersion = php -v 2>$null
        if ($LASTEXITCODE -eq 0) {
            $phpVersionLine = ($phpVersion -split "`n")[0]
            Write-Success "PHP installé: $phpVersionLine"
        } else {
            throw "PHP non trouvé"
        }
    } catch {
        Write-Error "PHP n'est pas installé ou n'est pas dans le PATH"
        Write-Info "Téléchargez PHP depuis: https://windows.php.net/download/"
        exit 1
    }
    
    # Vérifier Composer
    try {
        $composerVersion = composer -V 2>$null
        if ($LASTEXITCODE -eq 0) {
            Write-Success "Composer installé: $composerVersion"
        } else {
            throw "Composer non trouvé"
        }
    } catch {
        Write-Error "Composer n'est pas installé ou n'est pas dans le PATH"
        Write-Info "Téléchargez Composer depuis: https://getcomposer.org/download/"
        exit 1
    }
    
    # Vérifier Laravel
    if (!(Test-Path "artisan")) {
        Write-Error "Ce script doit être exécuté à la racine du projet Laravel"
        Write-Info "Fichier 'artisan' non trouvé dans le répertoire courant"
        exit 1
    }
    Write-Success "Projet Laravel détecté"
}

# Créer un backup
function New-Backup {
    Write-Header "CRÉATION D'UN BACKUP"
    
    $timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
    $backupDir = "backups\menu_sync_$timestamp"
    
    # Créer le dossier de backup
    New-Item -ItemType Directory -Path $backupDir -Force | Out-Null
    
    # Backup du header
    if (Test-Path "resources\views\layouts\header.blade.php") {
        Copy-Item "resources\views\layouts\header.blade.php" -Destination "$backupDir\" -Force
        Write-Success "Backup de header.blade.php créé"
    }
    
    # Backup de web.php
    if (Test-Path "routes\web.php") {
        Copy-Item "routes\web.php" -Destination "$backupDir\" -Force
        Write-Success "Backup de web.php créé"
    }
    
    # Backup des modules de routes
    if (Test-Path "routes\modules") {
        Copy-Item "routes\modules" -Destination "$backupDir\" -Recurse -Force
        Write-Success "Backup des modules de routes créé"
    }
    
    Write-Success "Backup créé dans: $backupDir"
    return $backupDir
}

# Créer les dossiers nécessaires
function New-Directories {
    Write-Header "CRÉATION DES DOSSIERS"
    
    # Dossiers de routes
    $routeDirs = @("routes\modules")
    foreach ($dir in $routeDirs) {
        if (!(Test-Path $dir)) {
            New-Item -ItemType Directory -Path $dir -Force | Out-Null
        }
    }
    Write-Success "Dossier routes\modules créé"
    
    # Dossiers de vues
    $viewDirs = @(
        "resources\views\banking\dashboard",
        "resources\views\banking\reconciliation",
        "resources\views\banking\reports",
        "resources\views\reports\sales",
        "resources\views\reports\products",
        "resources\views\reports\customers",
        "resources\views\reports\expenses",
        "resources\views\inventory\adjustments",
        "resources\views\receivables\reports"
    )
    
    foreach ($dir in $viewDirs) {
        if (!(Test-Path $dir)) {
            New-Item -ItemType Directory -Path $dir -Force | Out-Null
        }
    }
    Write-Success "Dossiers de vues créés"
    
    # Dossiers de contrôleurs
    $controllerDirs = @(
        "app\Http\Controllers\Banking",
        "app\Http\Controllers\Reports"
    )
    
    foreach ($dir in $controllerDirs) {
        if (!(Test-Path $dir)) {
            New-Item -ItemType Directory -Path $dir -Force | Out-Null
        }
    }
    Write-Success "Dossiers de contrôleurs créés"
}

# Créer les contrôleurs manquants
function New-Controllers {
    Write-Header "CRÉATION DES CONTRÔLEURS"
    
    $controllers = @(
        @{Name="Banking\BankingDashboardController"; Path="app\Http\Controllers\Banking\BankingDashboardController.php"},
        @{Name="Banking\BankReconciliationController"; Path="app\Http\Controllers\Banking\BankReconciliationController.php"},
        @{Name="Banking\BankReportController"; Path="app\Http\Controllers\Banking\BankReportController.php"},
        @{Name="Reports\ReportController"; Path="app\Http\Controllers\Reports\ReportController.php"},
        @{Name="Reports\SalesReportController"; Path="app\Http\Controllers\Reports\SalesReportController.php"},
        @{Name="Reports\ProductReportController"; Path="app\Http\Controllers\Reports\ProductReportController.php"},
        @{Name="Reports\CustomerReportController"; Path="app\Http\Controllers\Reports\CustomerReportController.php"},
        @{Name="Reports\ExpenseReportController"; Path="app\Http\Controllers\Reports\ExpenseReportController.php"}
    )
    
    foreach ($controller in $controllers) {
        if (!(Test-Path $controller.Path)) {
            Write-Host "Création de $($controller.Name)..." -ForegroundColor Gray
            php artisan make:controller $controller.Name
            if ($LASTEXITCODE -eq 0) {
                Write-Success "$($controller.Name) créé"
            } else {
                Write-Warning "Erreur lors de la création de $($controller.Name)"
            }
        } else {
            Write-Info "$($controller.Name) existe déjà"
        }
    }
    
    # Inventory Controller
    if (!(Test-Path "app\Http\Controllers\InventoryAdjustmentController.php")) {
        Write-Host "Création de InventoryAdjustmentController..." -ForegroundColor Gray
        php artisan make:controller InventoryAdjustmentController --resource
        if ($LASTEXITCODE -eq 0) {
            Write-Success "InventoryAdjustmentController créé"
        }
    } else {
        Write-Info "InventoryAdjustmentController existe déjà"
    }
}

# Créer la commande de vérification des routes
function New-CheckCommand {
    Write-Header "CRÉATION DE LA COMMANDE DE VÉRIFICATION"
    
    if (!(Test-Path "app\Console\Commands\CheckMenuRoutes.php")) {
        Write-Host "Création de la commande CheckMenuRoutes..." -ForegroundColor Gray
        php artisan make:command CheckMenuRoutes
        if ($LASTEXITCODE -eq 0) {
            Write-Success "Commande CheckMenuRoutes créée"
            Write-Info "⚠️  N'oubliez pas de copier le code du contrôleur dans ce fichier"
        }
    } else {
        Write-Warning "Commande CheckMenuRoutes existe déjà"
    }
}

# Créer la migration des permissions
function New-PermissionsMigration {
    Write-Header "CRÉATION DE LA MIGRATION DES PERMISSIONS"
    
    $migrationName = "add_missing_permissions_to_permissions_table"
    
    Write-Host "Création de la migration..." -ForegroundColor Gray
    php artisan make:migration $migrationName
    if ($LASTEXITCODE -eq 0) {
        Write-Success "Migration des permissions créée"
        Write-Info "⚠️  N'oubliez pas de copier le code de la migration"
    }
}

# Nettoyer le cache
function Clear-Cache {
    Write-Header "NETTOYAGE DU CACHE"
    
    Write-Host "Nettoyage du cache de configuration..." -ForegroundColor Gray
    php artisan config:clear
    Write-Success "Config cache cleared"
    
    Write-Host "Nettoyage du cache de l'application..." -ForegroundColor Gray
    php artisan cache:clear
    Write-Success "Application cache cleared"
    
    Write-Host "Nettoyage du cache des routes..." -ForegroundColor Gray
    php artisan route:clear
    Write-Success "Route cache cleared"
    
    Write-Host "Nettoyage du cache des vues..." -ForegroundColor Gray
    php artisan view:clear
    Write-Success "View cache cleared"
    
    Write-Host "Régénération de l'autoload..." -ForegroundColor Gray
    composer dump-autoload 2>&1 | Out-Null
    Write-Success "Composer autoload regenerated"
}

# Vérifier les routes
function Test-Routes {
    Write-Header "VÉRIFICATION DES ROUTES"
    
    Write-Info "Liste des routes principales:"
    php artisan route:list --columns=name,uri | Select-String "(sales|products|inventory|receivables|banking|reports)" | Select-Object -First 20
    
    Write-Host ""
    Write-Info "Pour voir toutes les routes, exécutez: php artisan route:list"
}

# Afficher le résumé
function Show-Summary {
    param([string]$BackupDir)
    
    Write-Header "RÉSUMÉ DE L'INSTALLATION"
    
    Write-Host ""
    Write-Host "✅ Installation terminée avec succès !" -ForegroundColor Green
    Write-Host ""
    Write-Host "📋 Prochaines étapes manuelles :" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "1. Copier le contenu du header.blade.php" -ForegroundColor White
    Write-Host "   → resources\views\layouts\header.blade.php" -ForegroundColor Gray
    Write-Host ""
    Write-Host "2. Copier les fichiers de routes dans routes\modules\" -ForegroundColor White
    Write-Host "   → inventory.php" -ForegroundColor Gray
    Write-Host "   → receivables.php" -ForegroundColor Gray
    Write-Host "   → banking.php (mise à jour)" -ForegroundColor Gray
    Write-Host "   → reports.php (mise à jour)" -ForegroundColor Gray
    Write-Host "   → products.php (mise à jour)" -ForegroundColor Gray
    Write-Host "   → settings.php (mise à jour)" -ForegroundColor Gray
    Write-Host ""
    Write-Host "3. Mettre à jour routes\web.php" -ForegroundColor White
    Write-Host ""
    Write-Host "4. Copier le code des contrôleurs" -ForegroundColor White
    Write-Host ""
    Write-Host "5. Copier le code de la migration des permissions" -ForegroundColor White
    Write-Host ""
    Write-Host "6. Exécuter les migrations:" -ForegroundColor White
    Write-Host "   php artisan migrate" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "7. Vérifier les routes:" -ForegroundColor White
    Write-Host "   php artisan menu:check-routes" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "8. Tester dans le navigateur" -ForegroundColor White
    Write-Host ""
    Write-Host "📁 Backup créé dans: $BackupDir" -ForegroundColor Green
    Write-Host ""
    Write-Host "📚 Documentation complète disponible dans les artifacts" -ForegroundColor Cyan
    Write-Host ""
}

# Menu principal
function Show-MainMenu {
    Clear-Host
    Write-Host ""
    Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
    Write-Host "║                                                            ║" -ForegroundColor Cyan
    Write-Host "║       Installation Synchronisation Menu SmartStore        ║" -ForegroundColor Green
    Write-Host "║                    Version 2.0                             ║" -ForegroundColor Yellow
    Write-Host "║                                                            ║" -ForegroundColor Cyan
    Write-Host "╚════════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Ce script va:" -ForegroundColor White
    Write-Host "  ✓ Créer un backup des fichiers existants" -ForegroundColor Gray
    Write-Host "  ✓ Créer les dossiers nécessaires" -ForegroundColor Gray
    Write-Host "  ✓ Générer les contrôleurs manquants" -ForegroundColor Gray
    Write-Host "  ✓ Créer la commande de vérification" -ForegroundColor Gray
    Write-Host "  ✓ Créer la migration des permissions" -ForegroundColor Gray
    Write-Host "  ✓ Nettoyer le cache" -ForegroundColor Gray
    Write-Host ""
    
    $response = Read-Host "Voulez-vous continuer? (O/N)"
    if ($response -notmatch '^[OoYy]$') {
        Write-Warning "Installation annulée"
        exit 1
    }
}

# Fonction principale
function Start-Installation {
    try {
        Show-MainMenu
        Test-Prerequisites
        $backupDir = New-Backup
        New-Directories
        New-Controllers
        New-CheckCommand
        New-PermissionsMigration
        Clear-Cache
        Test-Routes
        Show-Summary -BackupDir $backupDir
        
        Write-Host ""
        Write-Host "Appuyez sur une touche pour quitter..." -ForegroundColor Gray
        $null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
    }
    catch {
        Write-Error "Une erreur s'est produite: $_"
        Write-Host ""
        Write-Host "Appuyez sur une touche pour quitter..." -ForegroundColor Gray
        $null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
        exit 1
    }
}

# Exécution
Start-Installation
