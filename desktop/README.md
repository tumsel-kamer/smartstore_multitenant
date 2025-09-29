# Installation de SmartStore

## Pour le développement Web (Multiposte)

1. Assurez-vous que XAMPP est en cours d'exécution (Apache + MySQL).
2. Exécutez `composer install` à la racine du projet.
3. Configurez votre fichier `.env` pour MySQL.
4. Exécutez `php artisan migrate --seed`.
5. Lancez le serveur avec `php artisan serve`.

## Pour l'application de bureau (Monoposte)

1. Double-cliquez sur le fichier `install-smartstore-desktop.bat` pour installer les dépendances nécessaires.
2. Une fois l'installation terminée, double-cliquez sur le fichier `start-desktop.bat` pour lancer l'application.
   (La première exécution configurera automatiquement la base de données SQLite et peut prendre un moment).