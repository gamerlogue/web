<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Convert notifications.data from text to jsonb on PostgreSQL (and json on MySQL/MariaDB)
 * so JSON path queries like `where('data->reaction_id', ...)` work on PostgreSQL.
 */
return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE "notifications" ALTER COLUMN "data" TYPE jsonb USING "data"::jsonb');

            return;
        }

        if ($driver === 'mysql' || $driver === 'mariadb') {
            Schema::table('notifications', static function (Blueprint $table): void {
                $table->json('data')->change();
            });
        }
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE "notifications" ALTER COLUMN "data" TYPE text USING "data"::text');

            return;
        }

        if ($driver === 'mysql' || $driver === 'mariadb') {
            Schema::table('notifications', static function (Blueprint $table): void {
                $table->text('data')->change();
            });
        }
    }
};
