# ========================================
# SCRIPT DE BACKUP - SMARTSTORE
# ========================================

# Configuration
$DATE = Get-Date -Format "yyyyMMdd_HHmmss"
$BACKUP_DIR = "storage/backups/permissions_$DATE"

Write-Host "`n🔄 Démarrage du backup..." -ForegroundColor Cyan
Write-Host "📅 Date: $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')`n" -ForegroundColor Gray

# 1. Créer le dossier de backup
Write-Host "📁 Création du dossier de backup..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path $BACKUP_DIR | Out-Null
Write-Host "✅ Dossier créé: $BACKUP_DIR`n" -ForegroundColor Green

# 2. Backup de la base de données
Write-Host "📦 Backup de la base de données..." -ForegroundColor Yellow

# Lire les informations depuis .env
$envContent = Get-Content .env
$DB_CONNECTION = ($envContent | Select-String "DB_CONNECTION=").ToString().Split('=')[1]
$DB_DATABASE = ($envContent | Select-String "DB_DATABASE=").ToString().Split('=')[1]
$DB_USERNAME = ($envContent | Select-String "DB_USERNAME=").ToString().Split('=')[1]
$DB_PASSWORD = ($envContent | Select-String "DB_PASSWORD=").ToString().Split('=')[1]

Write-Host "   Type de DB: $DB_CONNECTION" -ForegroundColor Gray
Write-Host "   Nom DB: $DB_DATABASE" -ForegroundColor Gray

# Backup selon le type de base de données
switch ($DB_CONNECTION) {
    "mysql" {
        Write-Host "   Tentative de backup MySQL..." -ForegroundColor Gray
        $mysqldumpPath = "mysqldump"
        
        # Vérifier si mysqldump existe
        if (Get-Command $mysqldumpPath -ErrorAction SilentlyContinue) {
            $backupFile = "$BACKUP_DIR/database_backup.sql"
            
            # Créer le fichier de config MySQL temporaire (pour éviter l'avertissement de mot de passe)
            $mysqlConfigFile = "$BACKUP_DIR/my.cnf"
            @"
[client]
user=$DB_USERNAME
password=$DB_PASSWORD
"@ | Out-File -FilePath $mysqlConfigFile -Encoding ASCII
            
            & $mysqldumpPath --defaults-extra-file=$mysqlConfigFile $DB_DATABASE > $backupFile 2>&1
            
            if ($LASTEXITCODE -eq 0) {
                Write-Host "✅ Base de données MySQL sauvegardée" -ForegroundColor Green
                # Nettoyer le fichier de config
                Remove-Item $mysqlConfigFile -Force
            } else {
                Write-Host "⚠️  Erreur lors du backup MySQL" -ForegroundColor Red
                Write-Host "   Vous pouvez le faire manuellement avec:" -ForegroundColor Yellow
                Write-Host "   mysqldump -u $DB_USERNAME -p $DB_DATABASE > backup.sql" -ForegroundColor Gray
            }
        } else {
            Write-Host "⚠️  mysqldump non trouvé dans le PATH" -ForegroundColor Red
            Write-Host "   Installez MySQL client ou faites un backup manuel" -ForegroundColor Yellow
        }
    }
    
    "sqlite" {
        Write-Host "   Backup SQLite..." -ForegroundColor Gray
        $sqliteDb = "database/database.sqlite"
        if (Test-Path $sqliteDb) {
            Copy-Item $sqliteDb "$BACKUP_DIR/database.sqlite" -Force
            Write-Host "✅ Base de données SQLite sauvegardée" -ForegroundColor Green
        } else {
            Write-Host "⚠️  Fichier SQLite non trouvé: $sqliteDb" -ForegroundColor Red
        }
    }
    
    "pgsql" {
        Write-Host "   Pour PostgreSQL, utilisez:" -ForegroundColor Yellow
        Write-Host "   pg_dump -U $DB_USERNAME $DB_DATABASE > backup.sql" -ForegroundColor Gray
    }
    
    default {
        Write-Host "⚠️  Type de base de données non reconnu: $DB_CONNECTION" -ForegroundColor Red
    }
}

Write-Host ""

# 3. Backup des fichiers critiques
Write-Host "📄 Backup des fichiers critiques..." -ForegroundColor Yellow

# BladeServiceProvider
if (Test-Path "app/Providers/BladeServiceProvider.php") {
    Copy-Item "app/Providers/BladeServiceProvider.php" "$BACKUP_DIR/" -Force
    Write-Host "✅ BladeServiceProvider.php sauvegardé" -ForegroundColor Green
} else {
    Write-Host "⚠️  BladeServiceProvider.php non trouvé" -ForegroundColor Yellow
}

# MenuPermissionHelper
if (Test-Path "app/Traits/MenuPermissionHelper.php") {
    Copy-Item "app/Traits/MenuPermissionHelper.php" "$BACKUP_DIR/" -Force
    Write-Host "✅ MenuPermissionHelper.php sauvegardé" -ForegroundColor Green
} else {
    Write-Host "ℹ️  MenuPermissionHelper.php n'existe pas encore (normal)" -ForegroundColor Gray
}

# Fichier .env (sans les mots de passe)
Get-Content .env | Where-Object { $_ -notmatch "PASSWORD=" } | Out-File "$BACKUP_DIR/env_backup.txt"
Write-Host "✅ Configuration .env sauvegardée (sans mots de passe)" -ForegroundColor Green

Write-Host ""

# 4. Créer un commit et un tag Git
Write-Host "🔖 Création du tag Git..." -ForegroundColor Yellow

# Vérifier si c'est un repo Git
if (Test-Path ".git") {
    # Ajouter les fichiers
    git add .
    
    # Commit
    $commitMessage = "Backup avant harmonisation des permissions - $DATE"
    git commit -m $commitMessage 2>&1 | Out-Null
    
    # Tag
    $tagName = "backup-permissions-$(Get-Date -Format 'yyyyMMdd')"
    $tagMessage = "Point de restauration - $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')"
    git tag -a $tagName -m $tagMessage 2>&1
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✅ Tag Git créé: $tagName" -ForegroundColor Green
    } else {
        Write-Host "ℹ️  Tag déjà existant ou aucun changement à commiter" -ForegroundColor Gray
    }
} else {
    Write-Host "⚠️  Pas un dépôt Git - Tag non créé" -ForegroundColor Yellow
}

Write-Host ""

# 5. Créer un fichier README dans le backup
$readmeContent = @"
BACKUP SMARTSTORE - PERMISSIONS
================================

Date du backup: $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')
Type: Pré-migration harmonisation des permissions

Contenu:
--------
- database_backup.sql (si disponible)
- BladeServiceProvider.php
- MenuPermissionHelper.php (si existant)
- env_backup.txt (configuration sans mots de passe)

Restauration:
-------------
1. Base de données:
   mysql -u $DB_USERNAME -p $DB_DATABASE < database_backup.sql

2. Fichiers:
   Copy-Item BladeServiceProvider.php app/Providers/
   Copy-Item MenuPermissionHelper.php app/Traits/

3. Git:
   git checkout $tagName

Notes:
------
Ce backup a été créé automatiquement avant la migration
d'harmonisation des permissions du système SmartStore.
"@

$readmeContent | Out-File "$BACKUP_DIR/README.txt" -Encoding UTF8

# 6. Résumé final
Write-Host "════════════════════════════════════════" -ForegroundColor Cyan
Write-Host "✅ BACKUP TERMINÉ AVEC SUCCÈS" -ForegroundColor Green
Write-Host "════════════════════════════════════════" -ForegroundColor Cyan
Write-Host ""
Write-Host "📁 Dossier de backup:" -ForegroundColor Yellow
Write-Host "   $BACKUP_DIR" -ForegroundColor White
Write-Host ""
Write-Host "🔖 Tag Git:" -ForegroundColor Yellow
Write-Host "   backup-permissions-$(Get-Date -Format 'yyyyMMdd')" -ForegroundColor White
Write-Host ""
Write-Host "📝 Pour restaurer:" -ForegroundColor Yellow
Write-Host "   git checkout backup-permissions-$(Get-Date -Format 'yyyyMMdd')" -ForegroundColor Gray
Write-Host ""
Write-Host "➡️  Vous pouvez maintenant procéder à la migration" -ForegroundColor Green
Write-Host ""

# Demander confirmation avant de continuer
$continue = Read-Host "Voulez-vous voir le contenu du backup? (O/N)"
if ($continue -eq "O" -or $continue -eq "o") {
    Write-Host "`n📋 Contenu du backup:" -ForegroundColor Cyan
    Get-ChildItem $BACKUP_DIR | Format-Table Name, Length, LastWriteTime
}
