<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Les commandes Artisan fournies par l'application.
     *
     * @var array<int, class-string>
     */
    protected $commands = [
        // Ajoute ici tes commandes artisan personnalisées si besoin
    ];

    /**
     * Définir le planning des commandes.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Exemple : $schedule->command('inspire')->hourly();
    }

    /**
     * Enregistrer les commandes pour l'application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
