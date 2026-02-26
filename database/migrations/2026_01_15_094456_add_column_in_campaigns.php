<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {

            $table->unsignedBigInteger('template_meta_id')
                ->nullable()
                ->change();

            $table->unsignedBigInteger('template_evo_id')
                ->nullable();

            $table->foreign('template_evo_id')
                ->references('id')
                ->on('templates_evo');
        });

    }

    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {

            $table->dropForeign(['template_evo_id']);
            $table->dropColumn('template_evo_id');

            $table->unsignedBigInteger('template_meta_id')
                ->nullable(false)
                ->change();
        });
    }
};
