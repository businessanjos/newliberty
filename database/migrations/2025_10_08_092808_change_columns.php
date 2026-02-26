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
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['media_id']);
            $table->foreignId('templates_evo_id')->nullable()->constrained('templates_evo');
            $table->foreignId('templates_meta_id')->nullable()->constrained('templates_meta');
        });

        Schema::table('follow_up_messages', function (Blueprint $table) {
            $table->dropForeign(['media_id']);
            $table->foreignId('templates_evo_id')->nullable()->constrained('templates_evo');
            $table->foreignId('templates_meta_id')->nullable()->constrained('templates_meta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->foreign('media_id')->references('id')->on('upload_media')->onDelete('cascade');
            $table->dropForeign(['templates_evo_id']);
            $table->dropColumn('templates_evo_id');
            $table->dropForeign(['templates_meta_id']);
            $table->dropColumn('templates_meta_id');
        });

        Schema::table('follow_up_messages', function (Blueprint $table) {
            $table->unsignedBigInteger('media_id')->nullable()->change();
            $table->foreign('media_id')->references('id')->on('upload_media')->onDelete('cascade');
            $table->dropForeign(['templates_evo_id']);
            $table->dropColumn('templates_evo_id');
            $table->dropForeign(['templates_meta_id']);
            $table->dropColumn('templates_meta_id');
        });

    }
};
