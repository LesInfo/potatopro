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
        
{
    Schema::create('logisticas', function (Blueprint $table) {
        $table->id();
        
        // Chaves Estrangeiras (Relacionamentos)
        $table->foreignId('frota_id')->constrained('frotas')->onDelete('restrict');
        $table->foreignId('funcionario_id')->constrained('funcionarios')->onDelete('restrict');
        $table->foreignId('cultivar_id')->constrained('cultivares')->onDelete('restrict');
        $table->foreignId('localidade_id')->constrained('localidades')->onDelete('restrict');

        // Dados da Carga
        $table->integer('qtde_bags');
        $table->dateTime('data_saida');
        $table->dateTime('data_chegada')->nullable(); // Importante: nullable!
        
        // Dados do Recebimento
        $table->string('recebido_por')->nullable();
        $table->text('observacoes_chegada')->nullable();
        $table->string('status')->default('Em Trânsito');

        $table->timestamps();
    });
}
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logisticas');
    }
};
