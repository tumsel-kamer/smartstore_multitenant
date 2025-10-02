@echo off
echo Creation des fichiers .gitkeep...

mkdir storage\framework\cache\data 2>nul
mkdir storage\framework\sessions 2>nul
mkdir storage\framework\views 2>nul
mkdir storage\logs 2>nul
mkdir storage\app\backups 2>nul
mkdir bootstrap\cache 2>nul

type nul > storage\framework\cache\.gitkeep
type nul > storage\framework\cache\data\.gitkeep
type nul > storage\framework\sessions\.gitkeep
type nul > storage\framework\views\.gitkeep
type nul > storage\logs\.gitkeep
type nul > storage\app\backups\.gitkeep
type nul > bootstrap\cache\.gitkeep

echo Termine!
pause