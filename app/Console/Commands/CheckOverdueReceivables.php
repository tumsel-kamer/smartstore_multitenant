<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ReceivableService;

class CheckOverdueReceivables extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'receivables:check-overdue 
                          {--send-reminders : Envoyer des rappels automatiques}';

    /**
     * The console command description.
     */
    protected $description = 'Vérifie et met à jour les créances en retard';

    protected $receivableService;

    public function __construct(ReceivableService $receivableService)
    {
        parent::__construct();
        $this->receivableService = $receivableService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Vérification des créances en retard...');
        
        // Mettre à jour les statuts
        $updated = $this->receivableService->checkOverdueReceivables();
        $this->info("✅ {$updated} créance(s) mise(s) à jour en statut 'overdue'");

        // Envoyer des rappels si demandé
        if ($this->option('send-reminders')) {
            $this->info('📧 Envoi de rappels automatiques...');
            
            $result = $this->receivableService->sendAutomaticReminders(3);
            
            $this->info("✅ {$result['sent']} rappel(s) envoyé(s)");
            
            if ($result['failed'] > 0) {
                $this->warn("⚠️  {$result['failed']} rappel(s) échoué(s)");
            }
        }

        $this->info('✅ Vérification terminée');
        
        return Command::SUCCESS;
    }
}