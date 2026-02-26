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
        Schema::create('kanban_column', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kanban_board_id')->nullable();
            $table->foreign('kanban_board_id')->references('id')->on('kanban_board')->onDelete('cascade');
            $table->string('instructions')->nullable();
            $table->string('description')->nullable();
            $table->string('color')->nullable();
            $table->integer('order')->nullable();
            $table->integer('is_conversion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_kanban_column');
    }
};
