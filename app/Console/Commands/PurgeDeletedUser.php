<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PurgeDeletedUser extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'app:purge-deleted-user';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Permanently delete users who have been marked deleted for more than 30 days';

	/**
	 * Execute the console command.
	 */
	public function handle()
	{
		$this->info('Starting purge of deleted users...');

		// Get current time
		$now = Carbon::now();

		// Fetch users in deleted_users table older than 30 days
		$deletedUsers = DB::table('deleted_users')
			->where('deleted_at', '<', $now->subDays(30))
			->get();

		$count = $deletedUsers->count();

		if ($count === 0) {
			$this->info('No users to purge.');
			return 0;
		}

		// Delete them permanently
		DB::table('deleted_users')
			->where('deleted_at', '<', $now->subDays(30))
			->delete();

		$this->info("Purged {$count} deleted users successfully.");

		return 0;
	}
}
