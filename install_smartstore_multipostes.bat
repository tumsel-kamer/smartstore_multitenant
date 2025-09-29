@echo off
echo ========================================
echo    Installation smartstore Boutique multipostes
echo    Environnement: XAMPP Windows
echo ========================================
echo.

REM Vérification de l'environnement
echo [1/7] Verification de l'environnement...
where php >nul 2>nul
if errorlevel 1 (
    echo ERREUR: PHP non trouve dans le PATH
    echo Verifiez que XAMPP est installe et dans le PATH
    pause
    exit /b 1
)

where mysql >nul 2>nul
if errorlevel 1 (
    echo ERREUR: MySQL non trouve dans le PATH
    echo Demarrez MySQL depuis XAMPP Control Panel
    pause
    exit /b 1
)

echo ✓ PHP et MySQL detectes

REM Installation des dépendances Composer
echo.
echo [2/7] Installation des dependances...
if not exist vendor (
    echo Installation de Composer...
    composer install --no-interaction --prefer-dist --optimize-autoloader
    if errorlevel 1 (
        echo ERREUR: Installation Composer echouee
        pause
        exit /b 1
    )
) else (
    echo Mise a jour des dependances...
    composer update --no-interaction
)
echo ✓ Dependances installees

REM Configuration de l'environnement
echo.
echo [3/7] Configuration de l'environnement...
if not exist .env (
    copy .env.example .env
    echo ✓ Fichier .env cree
)

REM Configuration de la clé d'application
php artisan key:generate --ansi
echo ✓ Cle d'application generee

REM Publication des fichiers de configuration
echo.
echo [4/7] Publication des configurations...
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider" --quiet
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-migrations" --quiet
php artisan vendor:publish --tag="smartstore-config" --quiet
echo ✓ Configurations publiees

REM Création de la base de données
echo.
echo [5/7] Creation de la base de donnees...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS smartstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
if errorlevel 1 (
    echo ATTENTION: Impossible de creer la base automatiquement
    echo Creez manuellement la base 'smartstore' dans phpMyAdmin
    pause
) else (
    echo ✓ Base de donnees 'smartstore' creee
)

REM Migration des tables
echo.
echo [6/7] Migration des tables...
php artisan migrate --force
if errorlevel 1 (
    echo ERREUR: Migration echouee
    echo Verifiez la connexion a la base de donnees
    pause
    exit /b 1
)
echo ✓ Tables migrees

REM Installation smartstore multipostes
echo.
echo [7/7] Installation smartstore multipostes...
php artisan smartstore:install-multipostes --force
if errorlevel 1 (
    echo ERREUR: Installation smartstore echouee
    pause
    exit /b 1
)

REM Optimisation pour production
echo.
echo Optimisation pour production...
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo ✓ Cache optimise

echo.
echo ========================================
echo    Installation terminee avec succes!
echo ========================================
echo.
echo Pour demarrer l'application:
echo 1. Demarrez Apache et MySQL dans XAMPP
echo 2. Executez: php artisan serve
echo 3. Ouvrez: http://localhost:8000
echo.
echo Utilisateur admin par defaut:
echo Email: admin@boutique.local
echo Mot de passe: admin123
echo.
pause