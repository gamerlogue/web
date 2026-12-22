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
        Schema::table('library_entries', static function (Blueprint $table) {
            $table->timestamp('added_at')->nullable();
            $table->timestamp('service_updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('library_entries', static function (Blueprint $table) {
            $table->dropColumn(['added_at', 'service_updated_at']);
        });
    }
};
