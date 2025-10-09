<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class SystemNotificationsTableSeeder extends Seeder
{
    public function run()
    {
        if (!Schema::hasTable('system_notifications')) {
            $this->command->warn('La table system_notifications n\'existe pas.');
            return;
        }

        // Nettoyer la table
        DB::table('system_notifications')->delete();

        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "system_notifications"');
        }

        $notifications = [];

        // 1. NOTIFICATIONS DE STOCK (Niveaux bas)
        $stockNotifications = [
            [
                'title' => 'Niveau de stock critique',
                'message' => 'Le produit "iPhone 14 Pro" est en rupture de stock imminent. Stock actuel: 2 unités',
                'type' => 'stock_alert',
                'priority' => 'high',
                'related_type' => 'product',
                'related_id' => 1,
                'action_url' => '/products/1',
                'is_read' => false,
            ],
            [
                'title' => 'Stock faible détecté',
                'message' => 'Le produit "Samsung Galaxy S23" atteint le niveau minimum. Stock: 5 unités',
                'type' => 'stock_warning',
                'priority' => 'medium',
                'related_type' => 'product',
                'related_id' => 2,
                'action_url' => '/products/2',
                'is_read' => true,
            ],
            [
                'title' => 'Produit épuisé',
                'message' => 'Le produit "AirPods Pro" est complètement épuisé. Commander rapidement.',
                'type' => 'stock_out',
                'priority' => 'high',
                'related_type' => 'product',
                'related_id' => 3,
                'action_url' => '/products/3',
                'is_read' => false,
            ]
        ];

        // 2. NOTIFICATIONS DE VENTES
        $saleNotifications = [
            [
                'title' => 'Nouvelle vente enregistrée',
                'message' => 'Vente #VTE202400125 d\'un montant de 1.250,00 € effectuée avec succès.',
                'type' => 'sale_created',
                'priority' => 'low',
                'related_type' => 'sale',
                'related_id' => 15,
                'action_url' => '/sales/15',
                'is_read' => true,
            ],
            [
                'title' => 'Record de vente quotidien',
                'message' => 'Nouveau record: 5.420,00 € de chiffre d\'affaires aujourd\'hui.',
                'type' => 'sale_record',
                'priority' => 'medium',
                'related_type' => null,
                'related_id' => null,
                'action_url' => '/reports/sales',
                'is_read' => false,
            ],
            [
                'title' => 'Vente annulée',
                'message' => 'La vente #VTE202400118 a été annulée. Montant remboursé: 899,00 €',
                'type' => 'sale_cancelled',
                'priority' => 'medium',
                'related_type' => 'sale',
                'related_id' => 18,
                'action_url' => '/sales/18',
                'is_read' => true,
            ]
        ];

        // 3. NOTIFICATIONS SYSTÈME
        $systemNotifications = [
            [
                'title' => 'Sauvegarde automatique réussie',
                'message' => 'La sauvegarde quotidienne de la base de données a été effectuée avec succès.',
                'type' => 'backup_success',
                'priority' => 'low',
                'related_type' => null,
                'related_id' => null,
                'action_url' => '/admin/backups',
                'is_read' => true,
            ],
            [
                'title' => 'Mise à jour disponible',
                'message' => 'Une nouvelle version du système (v2.1.0) est disponible pour installation.',
                'type' => 'system_update',
                'priority' => 'medium',
                'related_type' => null,
                'related_id' => null,
                'action_url' => '/admin/updates',
                'is_read' => false,
            ],
            [
                'title' => 'Espace disque faible',
                'message' => 'L\'espace disque du serveur atteint 85%. Nettoyage recommandé.',
                'type' => 'disk_space',
                'priority' => 'high',
                'related_type' => null,
                'related_id' => null,
                'action_url' => '/admin/system',
                'is_read' => false,
            ]
        ];

        // 4. NOTIFICATIONS FINANCIÈRES
        $financialNotifications = [
            [
                'title' => 'Paiement en retard',
                'message' => 'Le client "Entreprise ABC" a un paiement en retard de 30 jours. Montant: 2.500,00 €',
                'type' => 'payment_overdue',
                'priority' => 'high',
                'related_type' => 'customer',
                'related_id' => 8,
                'action_url' => '/customers/8',
                'is_read' => false,
            ],
            [
                'title' => 'Seuil de rentabilité atteint',
                'message' => 'Félicitations! Le seuil de rentabilité mensuel a été atteint ce jour.',
                'type' => 'profit_target',
                'priority' => 'medium',
                'related_type' => null,
                'related_id' => null,
                'action_url' => '/reports/financial',
                'is_read' => true,
            ],
            [
                'title' => 'Dépense importante détectée',
                'message' => 'Une dépense de 8.750,00 € a été enregistrée pour le réapprovisionnement.',
                'type' => 'expense_alert',
                'priority' => 'medium',
                'related_type' => 'purchase',
                'related_id' => 12,
                'action_url' => '/purchases/12',
                'is_read' => false,
            ]
        ];

        // 5. NOTIFICATIONS UTILISATEURS
        $userNotifications = [
            [
                'title' => 'Nouvel utilisateur inscrit',
                'message' => 'Marie Dupont s\'est inscrite avec le rôle "Vendeur".',
                'type' => 'user_registered',
                'priority' => 'low',
                'related_type' => 'user',
                'related_id' => 5,
                'action_url' => '/users/5',
                'is_read' => true,
            ],
            [
                'title' => 'Connexion inhabituelle',
                'message' => 'Une connexion a été détectée depuis une nouvelle localisation (IP: 192.168.1.100).',
                'type' => 'security_alert',
                'priority' => 'high',
                'related_type' => 'user',
                'related_id' => 2,
                'action_url' => '/security/logs',
                'is_read' => false,
            ],
            [
                'title' => 'Anniversaire client',
                'message' => 'C\'est l\'anniversaire de Jean Martin aujourd\'hui! Envoyez-lui un message.',
                'type' => 'customer_birthday',
                'priority' => 'low',
                'related_type' => 'customer',
                'related_id' => 15,
                'action_url' => '/customers/15',
                'is_read' => false,
            ]
        ];

        // Fusionner toutes les notifications
        $allNotifications = array_merge(
            $stockNotifications,
            $saleNotifications,
            $systemNotifications,
            $financialNotifications,
            $userNotifications
        );

        // Préparer les données avec timestamps
        $now = Carbon::now();
        foreach ($allNotifications as $notification) {
            $daysAgo = rand(0, 30);
            $createdAt = $now->copy()->subDays($daysAgo);
            
            $notifications[] = array_merge($notification, [
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'expires_at' => $createdAt->addDays(30), // Expire dans 30 jours
            ]);
        }

        // Insérer les notifications
        foreach (array_chunk($notifications, 10) as $chunk) {
            DB::table('system_notifications')->insert($chunk);
        }

        // Statistiques
        $typesCount = [];
        $prioritiesCount = [];
        
        foreach ($notifications as $notification) {
            $typesCount[$notification['type']] = ($typesCount[$notification['type']] ?? 0) + 1;
            $prioritiesCount[$notification['priority']] = ($prioritiesCount[$notification['priority']] ?? 0) + 1;
        }

        $this->command->info('=== STATISTIQUES DES NOTIFICATIONS ===');
        $this->command->info('Par type:');
        foreach ($typesCount as $type => $count) {
            $this->command->info("- $type: $count notifications");
        }
        
        $this->command->info('Par priorité:');
        foreach ($prioritiesCount as $priority => $count) {
            $this->command->info("- $priority: $count notifications");
        }
        
        $unreadCount = count(array_filter($notifications, fn($n) => !$n['is_read']));
        $this->command->info("Total: " . count($notifications) . " notifications créées ($unreadCount non lues)");
    }
}