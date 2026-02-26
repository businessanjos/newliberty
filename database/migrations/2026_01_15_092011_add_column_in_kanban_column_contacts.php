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
        Schema::table('kanban_column_contacts', function (Blueprint $table) {
            $table->unsignedBigInteger('negotiation_id')->nullable();
            $table->foreign('negotiation_id')->references('id')->on('negotiations');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kanban_column_contacts', function (Blueprint $table) {
            $table->dropForeign(['negotiation_id']);

            $table->dropColumn('negotiation_id');
        });
    }
};
