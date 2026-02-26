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
        Schema::table('establishment_agendas', function (Blueprint $table) {
            $table->integer('scheduling_antecedence')->nullable();
            $table->integer('scheduling_max_days')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('establishment_agendas', function (Blueprint $table) {
            $table->dropColumn('scheduling_antecedence');
            $table->dropColumn('scheduling_max_days');
        });
    }
};
