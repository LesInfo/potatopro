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
    Schema::table('frotas', function (Blueprint $table) {
        // 1. Criamos a coluna se ela não existir, ou apenas garantimos o tipo correto
        // Usamos nullable() agora para não dar erro se você já tiver dados sem dono
        if (!Schema::hasColumn('frotas', 'funcionario_id')) {
            $table->unsignedBigInteger('funcionario_id')->nullable()->after('id');
        }

        // 2. Criamos o vínculo real (A Chave Estrangeira)
        $table->foreign('funcionario_id')
              ->references('id')
              ->on('funcionarios')
              ->onDelete('set null'); // Se o funcionário for apagado, o caminhão fica "Sem Dono"
    });
}

public function down(): void
{
    Schema::table('frotas', function (Blueprint $table) {
        $table->dropForeign(['funcionario_id']);
        // $table->dropColumn('funcionario_id'); // Opcional se quiser manter a coluna ao reverter
    });
}

};
