protected function schedule(Schedule $schedule)
{
    $schedule->command('quotes:mark-expired')->daily();
}