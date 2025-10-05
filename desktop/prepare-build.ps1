# Script de préparation du build pour SmartStore
Write-Host "=== Préparation du build SmartStore ===" -ForegroundColor Cyan

$desktopDir = $PSScriptRoot
$rootDir = Split-Path $desktopDir -Parent
$smartstoreAppDir = Join-Path $desktopDir "smartstore-app"
$phpPortableDir = Join-Path $desktopDir "php-portable"

Write-Host "`nDossier desktop: $desktopDir" -ForegroundColor Yellow
Write-Host "Dossier racine: $rootDir" -ForegroundColor Yellow

# Nettoyer les anciens dossiers
Write-Host "`n[1/4] Nettoyage des anciens dossiers..." -ForegroundColor Green
if (Test-Path $smartstoreAppDir) {
    Remove-Item $smartstoreAppDir -Recurse -Force
    Write-Host "  - smartstore-app supprimé" -ForegroundColor Gray
}
if (Test-Path $phpPortableDir) {
    Remove-Item $phpPortableDir -Recurse -Force
    Write-Host "  - php-portable supprimé" -ForegroundColor Gray
}

# Créer smartstore-app
Write-Host "`n[2/4] Copie de l'application Laravel..." -ForegroundColor Green
New-Item -ItemType Directory -Path $smartstoreAppDir -Force | Out-Null

$excludeDirs = @('desktop', 'node_modules', '.git', 'backup', 'php-portable', '.vscode')

Get-ChildItem $rootDir | Where-Object {
    $_.Name -notin $excludeDirs
} | ForEach-Object {
    $dest = Join-Path $smartstoreAppDir $_.Name
    Copy-Item $_.FullName $dest -Recurse -Force
    Write-Host "  - Copié: $($_.Name)" -ForegroundColor Gray
}

# Vérifications importantes
Write-Host "`n[3/4] Vérifications..." -ForegroundColor Green

$envDesktop = Join-Path $smartstoreAppDir ".env.desktop"
if (-not (Test-Path $envDesktop)) {
    Write-Host "  ❌ ERREUR: .env.desktop n'existe pas!" -ForegroundColor Red
    Write-Host "  Créez ce fichier dans la racine de votre projet Laravel" -ForegroundColor Yellow
} else {
    Write-Host "  ✓ .env.desktop OK" -ForegroundColor Green
}

$vendorAutoload = Join-Path $smartstoreAppDir "vendor\autoload.php"
if (-not (Test-Path $vendorAutoload)) {
    Write-Host "  ❌ ERREUR: vendor/autoload.php n'existe pas!" -ForegroundColor Red
    Write-Host "  Exécutez: composer install dans $rootDir" -ForegroundColor Yellow
} else {
    Write-Host "  ✓ vendor OK" -ForegroundColor Green
}

$seederFile = Join-Path $smartstoreAppDir "database\seeders\DatabaseSeeder.php"
if (-not (Test-Path $seederFile)) {
    Write-Host "  ⚠ ATTENTION: DatabaseSeeder.php n'existe pas" -ForegroundColor Yellow
    Write-Host "  Les seeders ne fonctionneront pas" -ForegroundColor Gray
} else {
    Write-Host "  ✓ DatabaseSeeder.php OK" -ForegroundColor Green
}

# Copier PHP portable
Write-Host "`n[4/4] Copie de PHP portable..." -ForegroundColor Green
$phpSource = Join-Path $rootDir "php-portable"
if (Test-Path $phpSource) {
    # Créer le dossier de destination
    New-Item -ItemType Directory -Path $phpPortableDir -Force | Out-Null
    
    # Copier le CONTENU du dossier (pas le dossier lui-même)
    Copy-Item (Join-Path $phpSource "*") $phpPortableDir -Recurse -Force
    Write-Host "  - PHP copié depuis: $phpSource" -ForegroundColor Gray
    
    $phpExe = Join-Path $phpPortableDir "php.exe"
    if (Test-Path $phpExe) {
        Write-Host "  ✓ php.exe trouvé" -ForegroundColor Green
    } else {
        Write-Host "  ❌ ERREUR: php.exe introuvable!" -ForegroundColor Red
    }
    
    $phpIni = Join-Path $phpPortableDir "php.ini"
    if (Test-Path $phpIni) {
        Write-Host "  ✓ php.ini trouvé" -ForegroundColor Green
    } else {
        Write-Host "  ⚠ ATTENTION: php.ini n'existe pas" -ForegroundColor Yellow
    }
} else {
    Write-Host "  ❌ ERREUR: Dossier php-portable introuvable à: $phpSource" -ForegroundColor Red
    Write-Host "  Veuillez créer ce dossier avec votre installation PHP portable" -ForegroundColor Yellow
}

# Résumé
Write-Host "`n=== Résumé ===" -ForegroundColor Cyan

$allOk = $true

Write-Host "`nsmarstore-app: " -NoNewline
if (Test-Path $smartstoreAppDir) {
    $itemCount = (Get-ChildItem $smartstoreAppDir -Recurse | Measure-Object).Count
    Write-Host "OK ($itemCount fichiers/dossiers)" -ForegroundColor Green
} else {
    Write-Host "MANQUANT" -ForegroundColor Red
    $allOk = $false
}

Write-Host "php-portable: " -NoNewline
if (Test-Path $phpPortableDir) {
    $phpExe = Join-Path $phpPortableDir "php.exe"
    if (Test-Path $phpExe) {
        Write-Host "OK" -ForegroundColor Green
    } else {
        Write-Host "INCOMPLET (php.exe manquant)" -ForegroundColor Red
        $allOk = $false
    }
} else {
    Write-Host "MANQUANT" -ForegroundColor Red
    $allOk = $false
}

Write-Host "vendor: " -NoNewline
if (Test-Path $vendorAutoload) {
    Write-Host "OK" -ForegroundColor Green
} else {
    Write-Host "MANQUANT - Exécutez 'composer install'" -ForegroundColor Red
    $allOk = $false
}

Write-Host "`n=== Préparation terminée ===" -ForegroundColor Cyan

if ($allOk) {
    Write-Host "✓ Tout est prêt ! Vous pouvez lancer: npm run build:portable" -ForegroundColor Green
} else {
    Write-Host "❌ Il y a des problèmes à corriger avant le build" -ForegroundColor Red
    Write-Host "Vérifiez les messages ci-dessus" -ForegroundColor Yellow
}