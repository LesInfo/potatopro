<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Criando a tabela com o nome definitivo: colheitas
        Schema::create('colheitas', function (Blueprint $table) {
            $table->id();

            // Chaves Estrangeiras (FKs)
            $table->foreignId('funcionario_id')->constrained('funcionarios')->onDelete('restrict');
            $table->foreignId('localidade_id')->constrained('localidades')->onDelete('restrict');
            
            // Para o Cultivar (mantendo o nullable se o registro puder começar sem cultivar):
            $table->foreignId('cultivar_id')->nullable()->constrained('cultivares')->onDelete('restrict');
          
            // Dados da Colheita
            $table->date('data_cadastro');
            $table->time('hora_inicial')->nullable();
            $table->time('hora_final')->nullable();
            $table->string('total_tempo')->nullable();

            // Valores e Quantidades
            $table->integer('qtde_sacas');
            $table->decimal('valor_saca', 10, 2);
            $table->decimal('valor_total_sacas', 10, 2);
            $table->integer('qtde_total_bags');
            $table->integer('total_sacas_sobra');

            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('colheitas');
    }
};

