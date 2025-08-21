Write-Host "Copie des polices FontAwesome..." -ForegroundColor Green

# Créer le dossier de destination
$destinationPath = "public\webfonts"
if (!(Test-Path $destinationPath)) {
    New-Item -ItemType Directory -Force -Path $destinationPath
    Write-Host "Dossier webfonts créé" -ForegroundColor Yellow
}

# Chemin source
$sourcePath = "node_modules\@fortawesome\fontawesome-free\webfonts\*"

# Copier les fichiers
if (Test-Path "node_modules\@fortawesome\fontawesome-free\webfonts") {
    Copy-Item -Path $sourcePath -Destination $destinationPath -Force
    Write-Host "Polices FontAwesome copiées avec succès !" -ForegroundColor Green
    
    # Lister les fichiers copiés
    Write-Host "`nFichiers copiés :" -ForegroundColor Cyan
    Get-ChildItem -Path $destinationPath | ForEach-Object { Write-Host "  - $($_.Name)" -ForegroundColor White }
} else {
    Write-Host "Erreur: FontAwesome n'est pas installé. Exécutez 'npm install @fortawesome/fontawesome-free'" -ForegroundColor Red
}

Write-Host "`nAppuyez sur une touche pour continuer..." -ForegroundColor Gray
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")