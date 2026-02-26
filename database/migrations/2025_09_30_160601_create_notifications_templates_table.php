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
        Schema::create('notifications_templates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('template_meta_id')->nullable();
            $table->integer('time')->nullable();
            $table->foreign('template_meta_id')->references('id')->on('templates_meta')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications_templates');
    }
};
