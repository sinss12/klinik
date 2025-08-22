    <?php



    use Illuminate\Console\Scheduling\Schedule;
    use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

    class Kernel extends ConsoleKernel
    {
        /**
         * Define the application's command schedule.
         */
        protected function schedule(Schedule $schedule)
        {
            // di app/Console/Kernel.php -> schedule()
            $schedule->command('reservations:send-reminders')->dailyAt('08:00');
        }
    }
