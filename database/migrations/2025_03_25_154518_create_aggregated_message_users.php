<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aggregated_message_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained();
            $table->integer('step')->default(1)->comment("1-recebido_evolution, 2-enviado_chat_gpt, 3-recebido_chat_gpt, 4-enviado_evolution");
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aggregated_message_users');
    }
};
