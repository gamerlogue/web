<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The app settings a user's devices share. A deleted setting stays as a null value, so that the
     * devices that haven't seen the deletion yet get it.
     */
    public function up(): void
    {
        Schema::create('account_settings', static function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('key', 100);
            $table->longText('value')->nullable();
            $table->unsignedBigInteger('revision');
            $table->timestamps();
            $table->unique(['user_id', 'key']);
            $table->index(['user_id', 'revision']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_settings');
    }
};
