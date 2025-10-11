<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

if ($argc < 2) {
    die("Usage: php restore_table.php <table>\n");cd 
}

$table = $argv[1];
$file = storage_path("backup/{$table}.csv");

if (!file_exists($file)) {
    die("Fichier de backup introuvable pour $table\n");
}

// Lecture CSV
$fp = fopen($file, 'r');
$headers = fgetcsv($fp);

DB::statement("DELETE FROM `$table`");

while (($row = fgetcsv($fp)) !== false) {
    $assoc = array_combine($headers, $row);

    $columns = implode('`, `', array_keys($assoc));
    $placeholders = rtrim(str_repeat('?, ', count($assoc)), ', ');

    DB::insert("INSERT INTO `$table` (`$columns`) VALUES ($placeholders)", array_values($assoc));
}

fclose($fp);
echo "Table $table restaurée depuis le backup.\n";