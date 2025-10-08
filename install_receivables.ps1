# ========================================
# Script d'installation du Module Créances
# SmartStore - BestComputer
# ========================================

Write-Host "╔════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║   Installation Module Créances - SmartStore   ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

$projectPath = "C:\xampp\htdocs\smartstore"

# Vérifier que le dossier existe
if (-not (Test-Path $projectPath)) {
    Write-Host "❌ Erreur: Le dossier $projectPath n'existe pas" -ForegroundColor Red
    exit 1
}

Set-Location $projectPath

Write-Host "📂 Dossier du projet: $projectPath" -ForegroundColor Green
Write-Host ""

# ========================================
# Étape 1: Vérifier les dépendances
# ========================================
Write-Host "🔍 Vérification des dépendances..." -ForegroundColor Yellow

# Vérifier Composer
if (-not (Get-Command composer -ErrorAction SilentlyContinue)) {
    Write-Host "❌ Composer n'est pas installé" -ForegroundColor Red
    exit 1
}
Write-Host "  ✓ Composer disponible" -ForegroundColor Green

# Vérifier PHP
if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    Write-Host "❌ PHP n'est pas installé" -ForegroundColor Red
    exit 1
}
Write-Host "  ✓ PHP disponible" -ForegroundColor Green

# Vérifier que Spatie Permission est installé
$composerJson = Get-Content "composer.json" | ConvertFrom-Json
if (-not $composerJson.require.'spatie/laravel-permission') {
    Write-Host "⚠️  Spatie Permission n'est pas installé" -ForegroundColor Yellow
    Write-Host "   Installation en cours..." -ForegroundColor Yellow
    composer require spatie/laravel-permission
    php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
}
Write-Host "  ✓ Spatie Permission disponible" -ForegroundColor Green

Write-Host ""

# ========================================
# Étape 2: Créer les dossiers nécessaires
# ========================================
Write-Host "📁 Création de la structure de dossiers..." -ForegroundColor Yellow

$directories = @(
    "app\Models",
    "app\Http\Controllers",
    "database\migrations",
    "routes\modules",
    "resources\views\receivables\reports"
)

foreach ($dir in $directories) {
    if (-not (Test-Path $dir)) {
        New-Item -ItemType Directory -Force -Path $dir | Out-Null
        Write-Host "  ✓ Créé: $dir" -ForegroundColor Green
    } else {
        Write-Host "  ✓ Existe: $dir" -ForegroundColor Gray
    }
}

Write-Host ""

# ========================================
# Étape 3: Vérifier les fichiers requis
# ========================================
Write-Host "📄 Vérification des fichiers du module..." -ForegroundColor Yellow

$requiredFiles = @(
    @{Path="app\Models\Receivable.php"; Type="Model"},
    @{Path="app\Models\ReceivablePayment.php"; Type="Model"},
    @{Path="app\Http\Controllers\ReceivableController.php"; Type="Controller"},
    @{Path="app\Http\Controllers\ReceivableReportController.php"; Type="Controller"},
    @{Path="routes\modules\receivables.php"; Type="Routes"},
    @{Path="resources\views\receivables\index.blade.php"; Type="View"},
    @{Path="resources\views\receivables\create.blade.php"; Type="View"},
    @{Path="resources\views\receivables\edit.blade.php"; Type="View"},
    @{Path="resources\views\receivables\show.blade.php"; Type="View"},
    @{Path="resources\views\receivables\reports\index.blade.php"; Type="View"},
    @{Path="resources\views\receivables\reports\aging.blade.php"; Type="View"},
    @{Path="resources\views\receivables\reports\by-customer.blade.php"; Type="View"},
    @{Path="resources\views\receivables\reports\payments.blade.php"; Type="View"},
    @{Path="resources\views\receivables\reports\reminders.blade.php"; Type="View"}
)

$missingFiles = @()

foreach ($file in $requiredFiles) {
    if (Test-Path $file.Path) {
        Write-Host "  ✓ $($file.Type): $($file.Path)" -ForegroundColor Green
    } else {
        Write-Host "  ❌ MANQUANT: $($file.Path)" -ForegroundColor Red
        $missingFiles += $file
    }
}

if ($missingFiles.Count -gt 0) {
    Write-Host ""
    Write-Host "⚠️  ATTENTION: $($missingFiles.Count) fichier(s) manquant(s)" -ForegroundColor Red
    Write-Host "   Veuillez créer ces fichiers avant de continuer." -ForegroundColor Yellow
    Write-Host ""
    
    $continue = Read-Host "Continuer quand même? (o/N)"
    if ($continue -ne "o") {
        exit 1
    }
}

Write-Host ""

# ========================================
# Étape 4: Vérifier web.php
# ========================================
Write-Host "🔗 Vérification de routes/web.php..." -ForegroundColor Yellow

$webPhp = Get-Content "routes\web.php" -Raw

if ($webPhp -notmatch "receivables\.php") {
    Write-Host "  ⚠️  La route receivables.php n'est pas incluse dans web.php" -ForegroundColor Yellow
    Write-Host "  📝 Ajout automatique..." -ForegroundColor Yellow
    
    # Trouver la ligne avec le dernier require
    $lines = Get-Content "routes\web.php"
    $lastRequireIndex = -1
    
    for ($i = $lines.Count - 1; $i -ge 0; $i--) {
        if ($lines[$i] -match "require __DIR__") {
            $lastRequireIndex = $i
            break
        }
    }
    
    if ($lastRequireIndex -gt -1) {
        $lines = $lines[0..$lastRequireIndex] + "    require __DIR__.'/modules/receivables.php';" + $lines[($lastRequireIndex + 1)..($lines.Count - 1)]
        $lines | Set-Content "routes\web.php"
        Write-Host "  ✓ Route ajoutée à web.php" -ForegroundColor Green
    } else {
        Write-Host "  ❌ Impossible de trouver où ajouter la route" -ForegroundColor Red
        Write-Host "     Ajoutez manuellement: require __DIR__.'/modules/receivables.php';" -ForegroundColor Yellow
    }
} else {
    Write-Host "  ✓ Route déjà incluse dans web.php" -ForegroundColor Green
}

Write-Host ""

# ========================================
# Étape 5: Vérifier menu-handler.js
# ========================================
Write-Host "🎨 Vérification de menu-handler.js..." -ForegroundColor Yellow

$menuHandlerPath = "public\js\menu-handler.js"

if (Test-Path $menuHandlerPath) {
    $menuHandler = Get-Content $menuHandlerPath -Raw
    
    if ($menuHandler -notmatch "'receivables'") {
        Write-Host "  ⚠️  Les routes créances ne sont pas dans menu-handler.js" -ForegroundColor Yellow
        Write-Host "     Ajoutez manuellement dans routeMap:" -ForegroundColor Yellow
        Write-Host "       'receivables': '/receivables'," -ForegroundColor Gray
        Write-Host "       'receivables-create': '/receivables/create'," -ForegroundColor Gray
        Write-Host "       'receivables-reports': '/receivables/reports'," -ForegroundColor Gray
    } else {
        Write-Host "  ✓ Routes créances présentes dans menu-handler.js" -ForegroundColor Green
    }
} else {
    Write-Host "  ⚠️  Fichier menu-handler.js introuvable" -ForegroundColor Yellow
}

Write-Host ""

# ========================================
# Étape 6: Exécuter les migrations
# ========================================
Write-Host "🗄️  Exécution des migrations..." -ForegroundColor Yellow

$migrationFile = Get-ChildItem "database\migrations" -Filter "*create_receivables_table.php" | Select-Object -First 1

if ($migrationFile) {
    Write-Host "  ✓ Fichier de migration trouvé: $($migrationFile.Name)" -ForegroundColor Green
    
    Write-Host "  📊 Lancement de la migration..." -ForegroundColor Yellow
    php artisan migrate --force
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "  ✓ Migration réussie" -ForegroundColor Green
    } else {
        Write-Host "  ❌ Erreur lors de la migration" -ForegroundColor Red
    }
} else {
    Write-Host "  ❌ Fichier de migration introuvable" -ForegroundColor Red
    Write-Host "     Créez le fichier: database/migrations/XXXX_create_receivables_table.php" -ForegroundColor Yellow
}

Write-Host ""

# ========================================
# Étape 7: Exécuter le seeder
# ========================================
Write-Host "🌱 Exécution du seeder des permissions..." -ForegroundColor Yellow

if (Test-Path "database\seeders\PermissionsSeeder.php") {
    Write-Host "  ✓ Seeder trouvé" -ForegroundColor Green
    
    Write-Host "  📊 Lancement du seeder..." -ForegroundColor Yellow
    php artisan db:seed --class=PermissionsSeeder --force
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "  ✓ Seeder exécuté avec succès" -ForegroundColor Green
    } else {
        Write-Host "  ❌ Erreur lors de l'exécution du seeder" -ForegroundColor Red
    }
} else {
    Write-Host "  ❌ PermissionsSeeder.php introuvable" -ForegroundColor Red
}

Write-Host ""

# ========================================
# Étape 8: Vérifier les permissions
# ========================================
Write-Host "🔐 Vérification des permissions..." -ForegroundColor Yellow

php artisan tinker --execute="
    use Spatie\Permission\Models\Permission;
    \$count = Permission::where('name', 'like', '%creances%')->count();
    echo \$count > 0 ? '✓ Permissions créances créées' : '❌ Permissions manquantes';
"

Write-Host ""

# ========================================
# Étape 9: Vider le cache
# ========================================
Write-Host "🧹 Nettoyage du cache..." -ForegroundColor Yellow

php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

Write-Host "  ✓ Cache vidé" -ForegroundColor Green

Write-Host ""

# ========================================
# Résumé final
# ========================================
Write-Host "╔════════════════════════════════════════════════╗" -ForegroundColor Green
Write-Host "║          Installation Terminée ! 🎉           ║" -ForegroundColor Green
Write-Host "╚════════════════════════════════════════════════╝" -ForegroundColor Green
Write-Host ""

Write-Host "📋 Prochaines étapes:" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Teste l'accès aux créances:" -ForegroundColor Yellow
Write-Host "   • Ouvre l'application Electron" -ForegroundColor Gray
Write-Host "   • Va dans Finances → Créances" -ForegroundColor Gray
Write-Host ""
Write-Host "2. Crée une créance de test:" -ForegroundColor Yellow
Write-Host "   php artisan tinker" -ForegroundColor Gray
Write-Host "   " -NoNewline
Write-Host "Receivable::factory()->create()" -ForegroundColor Gray
Write-Host ""
Write-Host "3. Consulte les rapports:" -ForegroundColor Yellow
Write-Host "   • Rapports → Créances" -ForegroundColor Gray
Write-Host ""

Write-Host "📚 Documentation:" -ForegroundColor Cyan
Write-Host "   Consulte INSTALLATION_CREANCES.md pour plus de détails" -ForegroundColor Gray
Write-Host ""

Write-Host "✨ Le module Créances est maintenant opérationnel !" -ForegroundColor Green
Write-Host ""