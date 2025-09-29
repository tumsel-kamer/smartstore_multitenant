# Installation de SmartStore

## Pour le développement Web (Multiposte)

1. Assurez-vous que XAMPP est en cours d'exécution (Apache + MySQL).
2. Exécutez `composer install` à la racine du projet.
3. Configurez votre fichier `.env` pour MySQL.
4. Exécutez `php artisan migrate --seed`.
5. Lancez le serveur avec `php artisan serve`.

## Pour l'application de bureau (Monoposte)

1. Naviguez dans le dossier `desktop`: `cd desktop`.
2. Exécutez `install-smartstore-desktop.bat` pour installer les dépendances.
3. Exécutez `start-desktop.bat` pour lancer l'application.
   (La première exécution configurera automatiquement la base de données SQLite).