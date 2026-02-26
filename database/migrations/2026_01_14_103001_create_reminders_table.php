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
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->time('hours_before')->default('00:00');
            $table->integer('days_before')->default(0);
            $table->boolean('status')->default(1);

            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')->references('id')->on('companies');

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');

            $table->unsignedBigInteger('template_evo_id')->nullable();
            $table->foreign('template_evo_id')->references('id')->on('templates_evo')->onDelete('cascade');

            $table->unsignedBigInteger('template_meta_id')->nullable();
            $table->foreign('template_meta_id')->references('id')->on('templates_meta')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
