<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('game_lists', static function (Blueprint $table) {
            $table->json('tiers')->nullable();
        });
        Schema::table('list_items', static function (Blueprint $table) {
            $table->string('tier', 36)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('list_items', static function (Blueprint $table) {
            $table->dropColumn('tier');
        });
        Schema::table('game_lists', static function (Blueprint $table) {
            $table->dropColumn('tiers');
        });
    }
};
