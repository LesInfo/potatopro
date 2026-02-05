<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
      public function up(): void
    {
        Schema::table('colheitas', function (Blueprint $table) {
            // 1. Removemos as chaves estrangeiras atuais
            $table->dropForeign(['funcionario_id']);
            $table->dropForeign(['localidade_id']);
            $table->dropForeign(['cultivar_id']);

            // 2. Recriamos com a regra RESTRICT para segurança total
            $table->foreign('funcionario_id')->references('id')->on('funcionarios')->onDelete('restrict');
            $table->foreign('localidade_id')->references('id')->on('localidades')->onDelete('restrict');
            $table->foreign('cultivar_id')->references('id')->on('cultivares')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('colheitas', function (Blueprint $table) {
            // Caso precise desfazer, volta para o estado anterior
            $table->dropForeign(['funcionario_id']);
            $table->dropForeign(['localidade_id']);
            $table->dropForeign(['cultivar_id']);
            
            $table->foreign('funcionario_id')->references('id')->on('funcionarios')->onDelete('cascade');
            $table->foreign('localidade_id')->references('id')->on('localidades')->onDelete('cascade');
            $table->foreign('cultivar_id')->references('id')->on('cultivares')->onDelete('set null');
        });
    }
};

