<?php
// scripts/recreate_orders.php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$backupDir = __DIR__ . '/../storage/backup';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0777, true);
}

// 1. Sauvegarde la table orders en JSON
$data = DB::table('orders')->get();
file_put_contents("{$backupDir}/orders_backup.json", $data->toJson(JSON_PRETTY_PRINT));
echo "Backup de `orders` effectué.\n";

// 2. Drop table
Schema::dropIfExists('orders');
echo "`orders` supprimée.\n";

// 3. Migre la nouvelle structure
exec('php artisan migrate --path=/database/migrations/recreate_orders_table.php');
echo "Migration exécutée.\n";

// 4. Réimporter données
$dataArray = json_decode(file_get_contents("{$backupDir}/orders_backup.json"), true);
foreach ($dataArray as $row) {
    DB::table('orders')->insert($row);
}
echo "Réimportation terminée.\n";