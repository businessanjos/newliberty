<?php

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
        if (Schema::hasColumn('kanban', 'user_id')) {
            Schema::table('kanban', function (Blueprint $table) {
                $table->dropForeign('kanban_user_id_foreign');
                $table->dropColumn([
                    'user_id',
                ]);
            });
        }
        if (Schema::hasColumn('kanban_lists', 'user_id')) {
            Schema::table('kanban_lists', function (Blueprint $table) {
                $table->dropForeign('kanban_lists_user_id_foreign');
                $table->dropColumn([
                    'user_id',
                ]);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
