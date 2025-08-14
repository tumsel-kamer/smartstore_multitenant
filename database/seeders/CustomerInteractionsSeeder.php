<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\CustomerInteraction;
use App\Models\CustomerDocument;
use App\Models\User;

class CustomerInteractionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::all();
        $users = User::all();

        if ($customers->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Aucun client ou utilisateur trouvé. Assurez-vous d\'exécuter CustomerSeeder et de créer des utilisateurs d\'abord.');
            return;
        }

        // Créer des interactions de test
        $interactions = [
            [
                'type' => 'call',
                'subject' => 'Appel de prospection',
                'description' => 'Premier contact avec le client pour présenter nos services. Client intéressé par nos solutions techniques.',
                'priority' => 'normal',
                'status' => 'completed',
                'duration_minutes' => 45,
                'outcome' => 'Client intéressé, demande un devis pour solution complète',
                'interaction_date' => now()->subDays(15)
            ],
            [
                'type' => 'email',
                'subject' => 'Envoi du devis détaillé',
                'description' => 'Transmission du devis personnalisé suite à la demande du client. Inclus les spécifications techniques et les délais.',
                'priority' => 'high',
                'status' => 'completed',
                'outcome' => 'Devis envoyé avec succès',
                'interaction_date' => now()->subDays(12)
            ],
            [
                'type' => 'meeting',
                'subject' => 'Réunion de négociation commerciale',
                'description' => 'Rencontre en présentiel pour discuter des conditions commerciales et finaliser l\'accord.',
                'priority' => 'high',
                'status' => 'completed',
                'duration_minutes' => 120,
                'outcome' => 'Accord conclu, signature prévue la semaine prochaine',
                'next_action' => 'Préparer les contrats définitifs',
                'interaction_date' => now()->subDays(8)
            ],
            [
                'type' => 'support',
                'subject' => 'Support technique - Installation',
                'description' => 'Assistance pour l\'installation et la configuration du système. Client rencontre quelques difficultés techniques.',
                'priority' => 'urgent',
                'status' => 'pending',
                'follow_up_date' => now()->addDays(2),
                'duration_minutes' => 90,
                'next_action' => 'Planifier intervention sur site',
                'interaction_date' => now()->subDays(2)
            ],
            [
                'type' => 'complaint',
                'subject' => 'Réclamation - Retard de livraison',
                'description' => 'Client mécontent du retard de livraison de sa commande. Demande des explications et une compensation.',
                'priority' => 'high',
                'status' => 'pending',
                'follow_up_date' => now()->addDay(),
                'next_action' => 'Contacter le service logistique et proposer une solution',
                'interaction_date' => now()->subDay()
            ],
            [
                'type' => 'follow_up',
                'subject' => 'Suivi satisfaction client',
                'description' => 'Appel de courtoisie pour s\'assurer de la satisfaction du client suite à la résolution de son problème.',
                'priority' => 'normal',
                'status' => 'pending',
                'follow_up_date' => now()->addDays(7),
                'interaction_date' => now()
            ]
        ];

        foreach ($customers->take(3) as $customer) {
            // Créer 2-4 interactions par client
            $customerInteractions = collect($interactions)->random(rand(2, 4));
            
            foreach ($customerInteractions as $interactionData) {
                CustomerInteraction::create(array_merge($interactionData, [
                    'customer_id' => $customer->id,
                    'user_id' => $users->random()->id
                ]));
            }
        }

        // Créer des documents de test (simulation - sans vrais fichiers)
        $documentTemplates = [
            [
                'title' => 'Contrat de service annuel',
                'description' => 'Contrat de maintenance et support technique pour l\'année 2024',
                'category' => 'contract',
                'file_name' => 'contrat_service_2024.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 245760 // ~240KB
            ],
            [
                'title' => 'Facture janvier 2024',
                'description' => 'Facture mensuelle pour les services rendus en janvier',
                'category' => 'invoice',
                'file_name' => 'facture_janvier_2024.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 102400 // ~100KB
            ],
            [
                'title' => 'Devis extension système',
                'description' => 'Proposition commerciale pour l\'extension du système existant',
                'category' => 'quote',
                'file_name' => 'devis_extension_2024.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 184320 // ~180KB
            ],
            [
                'title' => 'Correspondance - Réclamation résolue',
                'description' => 'Email de confirmation de résolution de la réclamation du 15/01/2024',
                'category' => 'correspondence',
                'file_name' => 'resolution_reclamation.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 71680 // ~70KB
            ],
            [
                'title' => 'Manuel d\'utilisation',
                'description' => 'Documentation technique complète du produit installé',
                'category' => 'technical',
                'file_name' => 'manuel_utilisation_v2.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 2097152 // ~2MB
            ],
            [
                'title' => 'Accord de confidentialité',
                'description' => 'NDA signé pour la collaboration sur le projet spécialisé',
                'category' => 'legal',
                'file_name' => 'nda_projet_special.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 153600 // ~150KB
            ],
            [
                'title' => 'Présentation produit',
                'description' => 'Slides de présentation utilisés lors de la réunion commerciale',
                'category' => 'other',
                'file_name' => 'presentation_produit.pptx',
                'mime_type' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'file_size' => 3145728 // ~3MB
            ]
        ];

        foreach ($customers->take(4) as $customer) {
            // Créer 1-3 documents par client
            $customerDocs = collect($documentTemplates)->random(rand(1, 3));
            
            foreach ($customerDocs as $docData) {
                // Simuler un chemin de fichier (sans créer le vrai fichier)
                $filePath = "customer_documents/{$customer->id}/" . time() . '_' . $docData['file_name'];
                
                CustomerDocument::create(array_merge($docData, [
                    'customer_id' => $customer->id,
                    'user_id' => $users->random()->id,
                    'file_path' => $filePath
                ]));
            }
        }

        $this->command->info('CustomerInteractionsSeeder completed successfully!');
        $this->command->info('Created interactions and documents for customers');
    }
}