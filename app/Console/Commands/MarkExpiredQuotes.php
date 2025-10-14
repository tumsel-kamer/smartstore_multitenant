<?php

namespace App\Console\Commands;

use App\Models\Quote;
use Illuminate\Console\Command;

class MarkExpiredQuotes extends Command
{
    protected $signature = 'quotes:mark-expired';
    protected $description = 'Marque automatiquement les devis expirés';

    public function handle()
    {
        $count = Quote::whereNotIn('status', [Quote::STATUS_EXPIRED, Quote::STATUS_CONVERTED])
            ->whereDate('valid_until', '<', now())
            ->update(['status' => Quote::STATUS_EXPIRED]);

        $this->info("$count devis marqués comme expirés.");
        
        return Command::SUCCESS;
    }
}