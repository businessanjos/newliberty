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
        Schema::create('personalities_niches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personality_id')->constrained('personalities');
            $table->foreignId('niche_id')->constrained('company_niches');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personalities_niches');
    }
};
