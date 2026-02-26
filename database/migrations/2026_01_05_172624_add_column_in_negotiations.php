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
        Schema::table('negotiations', function (Blueprint $table) {
            $table->unsignedBigInteger('lost_reason_negotiation_id')->nullable();
            $table->foreign('lost_reason_negotiation_id')->references('id')->on('lost_reason_negotiations')->onDelete('cascade');
            $table->text('lost_notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('negotiations', function (Blueprint $table) {
            $table->dropForeign(['lost_reason_negotiation_id']);

            $table->dropColumn(['lost_reason_negotiation_id', 'lost_notes']);
        });
    }
};
