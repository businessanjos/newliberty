<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ConvertTypeColumnInTagsTable extends Migration
{
    public function up()
    {
        // 1. Atualiza os dados de string para inteiros
        DB::table('tags')->where('type', 'mensagem_inicial')->update(['type' => 0]);
        DB::table('tags')->where('type', 'contexto_mensagem')->update(['type' => 6]);
        // Adicione mais mapeamentos conforme necessário

        // 2. Remove o default antigo (opcional, se necessário)
        // 3. Altera a coluna para inteiro SEM default
        Schema::table('tags', function (Blueprint $table) {
            $table->integer('type')->nullable(false)->default(null)->change();
        });
    }

    public function down()
    {
        // Reverte o tipo para string
        Schema::table('tags', function (Blueprint $table) {
            $table->string('type')->nullable(false)->default('mensagem_inicial')->change();
        });

        // Reverte os dados
        DB::table('tags')->where('type', 1)->update(['type' => 'mensagem_inicial']);
        DB::table('tags')->where('type', 2)->update(['type' => 'outro_tipo']);
        DB::table('tags')->where('type', 3)->update(['type' => 'resposta_automatica']);
    }
}


