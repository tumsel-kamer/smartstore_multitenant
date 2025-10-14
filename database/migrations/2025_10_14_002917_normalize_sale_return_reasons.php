<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ✅ CORRECTION : La colonne s'appelle 'reason' pas 'return_reason'
        $mapping = [
            // Anciennes valeurs possibles → Nouvelles valeurs
            'Product defect' => 'defective',
            'Produit défectueux' => 'defective',
            'defective' => 'defective', // Déjà correcte
            
            'Wrong product' => 'wrong_item',
            'Wrong item' => 'wrong_item',
            'Mauvais produit' => 'wrong_item',
            'Mauvais article' => 'wrong_item',
            'wrong_item' => 'wrong_item', // Déjà correcte
            
            'Damaged' => 'damaged',
            'Endommagé' => 'damaged',
            'Produit endommagé' => 'damaged',
            'damaged' => 'damaged', // Déjà correcte
            
            'Customer request' => 'customer_change_mind',
            'Customer change mind' => 'customer_change_mind',
            'Demande client' => 'customer_change_mind',
            'Changement d\'avis client' => 'customer_change_mind',
            'customer_change_mind' => 'customer_change_mind', // Déjà correcte
            
            'Other' => 'other',
            'Autre' => 'other',
            'other' => 'other', // Déjà correcte
        ];

        $updated = 0;
        $skipped = 0;

        // Récupérer toutes les valeurs distinctes actuellement en base
        $existingReasons = DB::table('sale_returns')
            ->select('reason')
            ->distinct()
            ->whereNotNull('reason')
            ->pluck('reason');

        echo "\n📊 Analyse des données existantes:\n";
        echo "   Valeurs uniques trouvées: " . $existingReasons->count() . "\n\n";

        foreach ($existingReasons as $reason) {
            if (empty($reason)) {
                continue;
            }

            if (isset($mapping[$reason])) {
                $newValue = $mapping[$reason];
                
                // Ne mettre à jour que si la valeur change
                if ($reason !== $newValue) {
                    $count = DB::table('sale_returns')
                        ->where('reason', $reason)
                        ->update(['reason' => $newValue]);
                    
                    echo "   ✅ '{$reason}' → '{$newValue}' ({$count} enregistrements)\n";
                    $updated += $count;
                } else {
                    $count = DB::table('sale_returns')
                        ->where('reason', $reason)
                        ->count();
                    echo "   ⏭️  '{$reason}' (déjà correcte, {$count} enregistrements)\n";
                    $skipped += $count;
                }
            } else {
                // Valeur non mappée → la convertir en 'other'
                $count = DB::table('sale_returns')
                    ->where('reason', $reason)
                    ->update(['reason' => 'other']);
                
                echo "   ⚠️  '{$reason}' → 'other' (valeur inconnue, {$count} enregistrements)\n";
                $updated += $count;
            }
        }

        echo "\n📈 Résumé:\n";
        echo "   - Mis à jour: {$updated}\n";
        echo "   - Déjà corrects: {$skipped}\n";
        echo "   - Total: " . ($updated + $skipped) . "\n\n";
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        echo "⚠️  Rollback non disponible. Restaurez depuis une sauvegarde si nécessaire.\n";
    }
};