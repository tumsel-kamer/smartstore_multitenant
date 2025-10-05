# ========================================
# Script d'installation des assets locaux via npm
# Pour Windows PowerShell
# ========================================

Write-Host "Installation des packages npm..." -ForegroundColor Cyan
npm install bootstrap@5.3.2 @fortawesome/fontawesome-free@6.4.0 chart.js@4.4.0 --save-dev

Write-Host ""
Write-Host "Creation des dossiers..." -ForegroundColor Cyan
New-Item -ItemType Directory -Force -Path "public/css" | Out-Null
New-Item -ItemType Directory -Force -Path "public/js" | Out-Null
New-Item -ItemType Directory -Force -Path "public/fonts" | Out-Null

Write-Host ""
Write-Host "Copie de Bootstrap..." -ForegroundColor Yellow
Copy-Item "node_modules/bootstrap/dist/css/bootstrap.min.css" -Destination "public/css/" -Force
Copy-Item "node_modules/bootstrap/dist/js/bootstrap.bundle.min.js" -Destination "public/js/" -Force

Write-Host ""
Write-Host "Copie de Font Awesome..." -ForegroundColor Yellow
Copy-Item "node_modules/@fortawesome/fontawesome-free/css/all.min.css" -Destination "public/css/" -Force
Copy-Item "node_modules/@fortawesome/fontawesome-free/css/fontawesome.min.css" -Destination "public/css/" -Force
Copy-Item "node_modules/@fortawesome/fontawesome-free/webfonts" -Destination "public/" -Recurse -Force

Write-Host ""
Write-Host "Copie de Chart.js..." -ForegroundColor Yellow
Copy-Item "node_modules/chart.js/dist/chart.umd.js" -Destination "public/js/chart.min.js" -Force

Write-Host ""
Write-Host "Creation du fichier Nunito..." -ForegroundColor Yellow

$nunitoCss = @'
/* Nunito Regular */
@font-face {
  font-family: 'Nunito';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: local('Nunito Regular'), local('Nunito-Regular');
}

/* Nunito Bold */
@font-face {
  font-family: 'Nunito';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: local('Nunito Bold'), local('Nunito-Bold');
}

/* Fallback vers sans-serif si Nunito n est pas disponible */
body {
  font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}
'@

$nunitoCss | Out-File -FilePath "public/fonts/nunito.css" -Encoding UTF8

Write-Host ""
Write-Host "Installation terminee !" -ForegroundColor Green
Write-Host ""
Write-Host "Fichiers installes :" -ForegroundColor Cyan
Write-Host "  - public/css/bootstrap.min.css" -ForegroundColor Green
Write-Host "  - public/css/all.min.css" -ForegroundColor Green
Write-Host "  - public/css/fontawesome.min.css" -ForegroundColor Green
Write-Host "  - public/js/bootstrap.bundle.min.js" -ForegroundColor Green
Write-Host "  - public/js/chart.min.js" -ForegroundColor Green
Write-Host "  - public/fonts/nunito.css" -ForegroundColor Green
Write-Host "  - public/webfonts/ (polices Font Awesome)" -ForegroundColor Green
Write-Host ""
Write-Host "Votre application est maintenant 100% offline !" -ForegroundColor Magenta
Write-Host ""
Write-Host "Astuce : Vous pouvez supprimer ces packages de node_modules :" -ForegroundColor Yellow
Write-Host "npm uninstall bootstrap @fortawesome/fontawesome-free chart.js" -ForegroundColor Gray