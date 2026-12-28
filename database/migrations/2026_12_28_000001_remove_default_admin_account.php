<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('email', 'admin@freelancer.test')
            ->where('usertype', 'admin')
            ->delete();
    }

    public function down(): void
    {
        // The removed account must not be restored with a predictable credential.
    }
};
