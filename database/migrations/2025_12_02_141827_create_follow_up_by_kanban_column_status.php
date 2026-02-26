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
        Schema::create('follow_up_by_kanban_column_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('follow_up_messages_id')->nullable();
            $table->foreign('follow_up_messages_id')->references('id')->on('follow_up_messages')->onDelete('cascade');
            $table->unsignedBigInteger('kanban_column_id')->nullable();
            $table->foreign('kanban_column_id')->references('id')->on('kanban_column')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('follow_up_by_kanban_column_status');
    }
};
