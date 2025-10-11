<?php
// scripts/backup_database.php
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php'; // Charge Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Nom du fichier avec horodatage
$date = date('Y-m-d_H-i-s');
$backupDir = __DIR__ . '/../storage/backup';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0777, true);
}

// Récupère toutes les tables
$tables = DB::select('SELECT name FROM sqlite_master WHERE type="table"');

foreach ($tables as $tableObj) {
    $table = $tableObj->name;
    if ($table === 'sqlite_sequence') continue; // Ignorer interne SQLite

    $data = DB::table($table)->get();
    file_put_contents("{$backupDir}/{$table}_{$date}.json", $data->toJson(JSON_PRETTY_PRINT));
    file_put_contents("{$backupDir}/{$table}_{$date}.csv", implode("\n", collect($data)->map(function ($row) {
        return implode(',', (array) $row);
    })->toArray()));
}

echo "Backup complet dans {$backupDir}.\n";