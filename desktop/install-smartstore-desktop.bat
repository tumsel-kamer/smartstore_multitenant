@echo off
setlocal

echo =======================================================
echo  Installation des dependances pour SmartStore Desktop
echo =======================================================
echo.

REM Verifie si npm est installe
where npm >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERREUR] npm n'est pas trouve. Veuillez installer Node.js (https://nodejs.org/) et vous assurer qu'il est dans votre PATH.
    pause
    exit /b 1
)

echo Lancement de "npm install"... Cela peut prendre quelques minutes.
npm install

echo.
echo Installation terminee avec succes!
echo Vous pouvez maintenant lancer l'application avec "npm start" ou en executant le fichier "start-desktop.bat".
echo.
pause