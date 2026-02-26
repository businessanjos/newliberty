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
        Schema::create('establishment_ag_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('establishment_agenda_id')->constrained();
            $table->string('google_id');
            $table->datetime('start');
            $table->datetime('end');
            $table->foreignId('contact_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('establishment_ag_appointments');
    }
};
