<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::table('deleted_users', function (Blueprint $table) {
			$table->boolean('verified')->default(0);
			$table->boolean('suspended')->default(0);
		});
	}

	public function down(): void
	{
		Schema::table('deleted_users', function (Blueprint $table) {
		});
	}
};
