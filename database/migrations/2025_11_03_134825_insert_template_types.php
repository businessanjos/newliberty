<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('template_types')->insert([
            'description' => 'Mensagens rápidas',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('template_types')
            ->where('name', 'Mensagens rápidas')
            ->delete();
    }
};
