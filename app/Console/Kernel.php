<?php

namespace App\Console\Schedules;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
	protected function schedule(Schedule $schedule): void
	{
		$schedule->command('app:purge-deleted-user')->daily();
	}

	protected function commands(): void
	{
		$this->load(__DIR__ . '/Commands');
	}
}
