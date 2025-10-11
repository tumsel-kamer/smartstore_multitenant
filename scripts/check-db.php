<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== VÉRIFICATION BASE DE DONNÉES ===\n";

// Tables
echo "\n📊 TABLES EXISTANTES:\n";
$tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
foreach ($tables as $table) {
    $count = DB::table($table->name)->count();
    echo "- {$table->name} ($count enregistrements)\n";
}

// Structure quotes
echo "\n📝 STRUCTURE QUOTES:\n";
$columns = Schema::getColumnListing('quotes');
echo implode(', ', $columns) . "\n";

// Structure quote_items  
echo "\n📝 STRUCTURE QUOTE_ITEMS:\n";
$columns = Schema::getColumnListing('quote_items');
echo implode(', ', $columns) . "\n";

// Données
echo "\n🔢 DONNÉES:\n";
echo "Quotes: " . App\Models\Quote::count() . "\n";
echo "QuoteItems: " . App\Models\QuoteItem::count() . "\n";

// Premier quote avec ses items
$quote = App\Models\Quote::with('items')->first();
if ($quote) {
    echo "\n📄 EXEMPLE DE DEVIS:\n";
    echo "Reference: {$quote->reference}\n";
    echo "Client: {$quote->customer->name}\n";
    echo "Items: " . $quote->items->count() . "\n";
    foreach ($quote->items as $item) {
        echo "  - {$item->description}: {$item->quantity} x {$item->unit_price} = {$item->total_price}\n";
    }
}
