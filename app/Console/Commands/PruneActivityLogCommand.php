<?php

namespace App\Console\Commands;

use App\Models\Activity;
use Carbon\Carbon;
use Illuminate\Console\Command;

class PruneActivityLogCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'activity:prune {--days=30 : The number of days of activity logs to keep.} {--force : Force the operation to run without confirmation.}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prune old activity logs from the database.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');

        if ($days <= 0) {
            $this->error('The --days option must be a positive number.');
            return Command::FAILURE;
        }

        $this->info("This command will delete activity logs older than {$days} days.");

        if (!$this->option('force')) {
            if (!$this->confirm('Do you wish to continue?')) {
                $this->info('Operation cancelled.');
                return Command::SUCCESS;
            }
        }

        $this->info('Pruning old activity logs...');

        $cutoffDate = Carbon::now()->subDays($days);

        $count = Activity::where('created_at', '<=', $cutoffDate)->delete();

        if ($count > 0) {
            $this->info("Successfully deleted {$count} old activity log(s).");
        } else {
            $this->info('No old activity logs to prune.');
        }

        return Command::SUCCESS;
    }
}