<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
      

    public function up(): void
{
    Schema::table('frotas', function (Blueprint $table) {
        // Cria a FK vinculando ao dono do veículo (Funcionário/Parceiro)
        $table->unsignedBigInteger('funcionario_id')->nullable()->after('id');
        
        $table->foreign('funcionario_id')
              ->references('id')
              ->on('funcionarios')
              ->onDelete('set null'); // Se o dono for deletado, o veículo fica sem dono mas permanece no banco
    });
}

public function down(): void
{
    Schema::table('frotas', function (Blueprint $table) {
        $table->dropForeign(['funcionario_id']);
        $table->dropColumn('funcionario_id');
    });
}
};
