# smart_backup_and_migrate.ps1
# === CONFIG ===
$projectPath = "C:\chemin\vers\tonprojet"
$backupDir = "$projectPath\storage\backup"
$date = Get-Date -Format "yyyy-MM-dd_HH-mm-ss"

# Aller dans le projet
Set-Location $projectPath

# Vérifier que le dossier backup existe
if (-Not (Test-Path $backupDir)) {
    New-Item -ItemType Directory -Force -Path $backupDir | Out-Null
}

Write-Host "=== 1) Sauvegarde de toutes les tables ==="
# Suppose qu'on a un script PHP qui exporte la liste et le contenu des tables en JSON/CSV
php .\scripts\backup_database.php

# Charger la liste des tables avant migration
$tablesBefore = php .\scripts\list_tables.php | Out-String
$tablesBefore = $tablesBefore.Trim().Split("`n") | ForEach-Object { $_.Trim() }

Write-Host "=== 2) Migration Laravel ==="
php artisan migrate

# Charger la liste des tables après migration
$tablesAfter = php .\scripts\list_tables.php | Out-String
$tablesAfter = $tablesAfter.Trim().Split("`n") | ForEach-Object { $_.Trim() }

Write-Host "=== 3) Identification des tables changées ==="
$tablesDeleted = $tablesBefore | Where-Object { $_ -notin $tablesAfter }
$tablesNew = $tablesAfter   | Where-Object { $_ -notin $tablesBefore }

if ($tablesDeleted.Count -eq 0 -and $tablesNew.Count -eq 0) {
    Write-Host "Aucune table supprimée ou créée. Pas de restauration nécessaire."
} else {
    Write-Host "Tables supprimées : $($tablesDeleted -join ', ')"
    foreach ($table in $tablesDeleted) {
        Write-Host "Restauration de $table depuis le backup..."
        php .\scripts\restore_table.php $table
    }
}

Write-Host "=== Opération terminée ==="