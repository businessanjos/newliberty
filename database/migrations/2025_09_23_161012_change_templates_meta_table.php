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
        Schema::table('templates_meta', function (Blueprint $table) {
            $table->dropColumn('heard_midia');
            $table->string('header_midia', 1024)->nullable();
            $table->string('header_midia_meta_id', 1024)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('templates_meta', function (Blueprint $table) {
            $table->string('heard_midia',500)->nullable();
            $table->dropColumn('header_midia');
            $table->dropColumn('header_midia_meta_id');
        });
    }
};
