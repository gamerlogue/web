<?php

declare(strict_types=1);

use App\Models\LibraryEntry;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('played_time_logs', static function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(LibraryEntry::class)->constrained()->cascadeOnDelete();
            $table->integer('game_id');
            $table->integer('minutes');
            $table->timestamp('logged_at');

            $table->index(['user_id', 'logged_at']);
        });

        // The time already played has no history: each entry's total becomes one baseline row, dated
        // the way the yearly statistics place the entry.
        DB::table('played_time_logs')->insertUsing(
            ['user_id', 'library_entry_id', 'game_id', 'minutes', 'logged_at'],
            DB::table('library_entries')
                ->where('played_time', '>', 0)
                ->select(['user_id', 'id', 'game_id', 'played_time'])
                ->selectRaw('COALESCE(end_date, start_date, created_at)'),
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('played_time_logs');
    }
};
