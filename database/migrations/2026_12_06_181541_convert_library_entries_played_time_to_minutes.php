<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * `played_time` moves from hours to minutes. A bulk query skips model events, so cached
     * statistics show the new values once they expire (a day).
     */
    public function up(): void
    {
        DB::table('library_entries')->whereNotNull('played_time')->update(['played_time' => DB::raw('played_time * 60')]);
    }

    /**
     * Back to hours; minutes saved after the switch lose their remainder.
     */
    public function down(): void
    {
        DB::table('library_entries')->whereNotNull('played_time')->update(['played_time' => DB::raw('played_time / 60')]);
    }
};
