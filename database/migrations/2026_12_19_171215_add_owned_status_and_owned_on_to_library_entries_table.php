<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array STATUSES = ['PLAYING', 'COMPLETED', 'PAUSED', 'ABANDONED', 'BACKLOG'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->setStatuses([...self::STATUSES, 'OWNED']);
        Schema::table('library_entries', static function (Blueprint $table) {
            $table->json('owned_on')->default('[]');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('library_entries')->where('status', 'OWNED')->update(['status' => 'BACKLOG']);
        $this->setStatuses(self::STATUSES);
        Schema::table('library_entries', static function (Blueprint $table) {
            $table->dropColumn('owned_on');
        });
    }

    /**
     * On pgsql an enum is a varchar with a check constraint, which `change()` cannot alter.
     *
     * @param  list<string>  $statuses
     */
    private function setStatuses(array $statuses): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            Schema::table('library_entries', static function (Blueprint $table) use ($statuses) {
                $table->enum('status', $statuses)->change();
            });

            return;
        }

        $values = implode(', ', array_map(static fn (string $status): string => "'$status'", $statuses));
        DB::statement('alter table library_entries drop constraint library_entries_status_check');
        DB::statement("alter table library_entries add constraint library_entries_status_check check (status in ($values))");
    }
};
