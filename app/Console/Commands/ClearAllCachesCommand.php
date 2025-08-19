<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ClearAllCachesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:clear-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear all application caches: application, config, route, view, and events.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $this->info('Clearing all application caches...');

        $commands = [
            'cache:clear',      // Application Cache
            'config:clear',     // Config Cache
            'route:clear',      // Route Cache
            'view:clear',       // View Cache
            'event:clear',      // Event Cache
            'optimize:clear',   // Clears all compiled files
        ];

        foreach ($commands as $command) {
            $this->line("Running: php artisan {$command}");
            Artisan::call($command);
            $this->info("Successfully cleared {$command}.");
            $this->newLine();
        }

        $this->info('All caches have been cleared successfully!');
        return Command::SUCCESS;
    }
}
