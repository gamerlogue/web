<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', static function (Blueprint $table): void {
            $table->index(['notifiable_type', 'notifiable_id', 'read_at', 'created_at'], 'notifications_notifiable_read_created_index');
        });

        Schema::table('library_entries', static function (Blueprint $table): void {
            $table->index('user_id', 'library_entries_user_id_index');
            $table->dropForeign(['user_id']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('game_lists', static function (Blueprint $table): void {
            $table->index(['user_id', 'visibility'], 'game_lists_user_visibility_index');
        });

        Schema::table('list_items', static function (Blueprint $table): void {
            $table->index(['list_id', 'position', 'id'], 'list_items_list_position_id_index');
        });

        Schema::table('activities', static function (Blueprint $table): void {
            $table->index(['user_id', 'created_at', 'id'], 'activities_user_created_id_index');
        });

        Schema::table('comments', static function (Blueprint $table): void {
            $table->index(['commentable_type', 'commentable_id', 'created_at', 'id'], 'comments_commentable_created_id_index');
            $table->index('user_id', 'comments_user_id_index');
        });

        Schema::table('reactions', static function (Blueprint $table): void {
            $table->index(['reactable_type', 'reactable_id', 'type'], 'reactions_reactable_type_index');
        });

        Schema::table('device_tokens', static function (Blueprint $table): void {
            $table->index('user_id', 'device_tokens_user_id_index');
        });
    }

    /**
     * InnoDB drops a foreign key's implicit index once another index starts with its column, so
     * the indexes on `user_id` added above end up backing those foreign keys: each is dropped
     * between dropping and restoring its foreign key, or MariaDB refuses with errno 150.
     */
    public function down(): void
    {
        Schema::table('device_tokens', static function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropIndex('device_tokens_user_id_index');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('reactions', static function (Blueprint $table): void {
            $table->dropIndex('reactions_reactable_type_index');
        });

        Schema::table('comments', static function (Blueprint $table): void {
            $table->dropIndex('comments_commentable_created_id_index');
            $table->dropForeign(['user_id']);
            $table->dropIndex('comments_user_id_index');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('activities', static function (Blueprint $table): void {
            $table->dropIndex('activities_user_created_id_index');
        });

        Schema::table('list_items', static function (Blueprint $table): void {
            $table->dropIndex('list_items_list_position_id_index');
        });

        Schema::table('game_lists', static function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropIndex('game_lists_user_visibility_index');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('library_entries', static function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropIndex('library_entries_user_id_index');
            $table->foreign('user_id')->references('id')->on('users');
        });

        Schema::table('notifications', static function (Blueprint $table): void {
            $table->dropIndex('notifications_notifiable_read_created_index');
        });
    }
};
