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
        Schema::create('templates_evo', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->boolean('status')->default(1);
            $table->string('header_text', 60)->nullable();
            $table->enum('header_format', ['TEXT', 'IMAGE', 'VIDEO', 'AUDIO', 'DOCUMENT', 'LOCATION'])->nullable();
            $table->string('header_midia', 500)->nullable();
            $table->string('body_text', 1024);
            $table->foreignId('template_types_id')->constrained();
            $table->foreignId('company_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('templates_evo');
    }
};
