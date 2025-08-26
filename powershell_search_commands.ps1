# PowerShell Commands to Find Incorrect Route References

# 1. Search for the exact problematic route name
Write-Host "=== Searching for 'order-returns.index' ===" -ForegroundColor Yellow
Get-ChildItem -Path "resources\", "app\" -Include "*.php", "*.blade.php" -Recurse | Select-String -Pattern "order-returns\.index" | ForEach-Object { 
    Write-Host "$($_.Filename):$($_.LineNumber) - $($_.Line.Trim())" -ForegroundColor Red 
}

Write-Host "`n=== Searching for any 'order-returns.' routes ===" -ForegroundColor Yellow
Get-ChildItem -Path "resources\", "app\" -Include "*.php", "*.blade.php" -Recurse | Select-String -Pattern "order-returns\." | ForEach-Object { 
    Write-Host "$($_.Filename):$($_.LineNumber) - $($_.Line.Trim())" -ForegroundColor Red 
}

# 2. Search for route() function calls with order-returns
Write-Host "`n=== Searching for route() calls with 'order-returns' ===" -ForegroundColor Yellow
Get-ChildItem -Path "resources\", "app\" -Include "*.php", "*.blade.php" -Recurse | Select-String -Pattern "route\s*\(\s*['\"]order-returns" | ForEach-Object { 
    Write-Host "$($_.Filename):$($_.LineNumber) - $($_.Line.Trim())" -ForegroundColor Red 
}

# 3. Search for URL generation with order-returns
Write-Host "`n=== Searching for URL generation with 'order-returns' ===" -ForegroundColor Yellow
Get-ChildItem -Path "resources\", "app\" -Include "*.php", "*.blade.php" -Recurse | Select-String -Pattern "url\s*\(\s*['\"]order-returns" | ForEach-Object { 
    Write-Host "$($_.Filename):$($_.LineNumber) - $($_.Line.Trim())" -ForegroundColor Red 
}

# 4. Search for redirect calls with order-returns
Write-Host "`n=== Searching for redirect() calls with 'order-returns' ===" -ForegroundColor Yellow
Get-ChildItem -Path "resources\", "app\" -Include "*.php", "*.blade.php" -Recurse | Select-String -Pattern "redirect\(\).*route.*order-returns|route.*order-returns.*redirect" | ForEach-Object { 
    Write-Host "$($_.Filename):$($_.LineNumber) - $($_.Line.Trim())" -ForegroundColor Red 
}

# 5. Search in specific common locations
Write-Host "`n=== Searching in Navigation Files ===" -ForegroundColor Yellow
Get-ChildItem -Path "resources\views\layouts\", "resources\views\components\" -Include "*.blade.php" -Recurse -ErrorAction SilentlyContinue | Select-String -Pattern "order-returns" | ForEach-Object { 
    Write-Host "$($_.Filename):$($_.LineNumber) - $($_.Line.Trim())" -ForegroundColor Red 
}

# 6. Search in Controllers
Write-Host "`n=== Searching in Controllers ===" -ForegroundColor Yellow
Get-ChildItem -Path "app\Http\Controllers\" -Include "*.php" -Recurse | Select-String -Pattern "order-returns" | ForEach-Object { 
    Write-Host "$($_.Filename):$($_.LineNumber) - $($_.Line.Trim())" -ForegroundColor Red 
}

# 7. Search for form actions
Write-Host "`n=== Searching for form actions with 'order-returns' ===" -ForegroundColor Yellow
Get-ChildItem -Path "resources\" -Include "*.blade.php" -Recurse | Select-String -Pattern "action.*=.*route.*order-returns|action.*=.*order-returns" | ForEach-Object { 
    Write-Host "$($_.Filename):$($_.LineNumber) - $($_.Line.Trim())" -ForegroundColor Red 
}

# 8. Search for JavaScript/AJAX references
Write-Host "`n=== Searching for JavaScript references to 'order-returns' ===" -ForegroundColor Yellow
Get-ChildItem -Path "resources\", "public\" -Include "*.js", "*.blade.php" -Recurse | Select-String -Pattern "order-returns" | ForEach-Object { 
    Write-Host "$($_.Filename):$($_.LineNumber) - $($_.Line.Trim())" -ForegroundColor Red 
}

Write-Host "`n=== Search Complete ===" -ForegroundColor Green
Write-Host "If no results are shown above, the pattern wasn't found in the searched locations." -ForegroundColor Green