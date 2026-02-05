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
        Schema::create('frotas', function (Blueprint $table) {
            $table->id();
            $table->string('placa', 8)->unique();
            $table->string('chassi', 17)->unique();
            $table->string('marca');
            $table->string('modelo');
            $table->string('tipo_veiculo');
            $table->decimal('capacidade_kg', 10, 2);
            $table->string('cor');
            $table->enum('proprietario', ['Propria', 'Terceiro', 'Agregado']);
            $table->date('data_cadastro'); // Campo sugerido para o controle administrativo
            $table->boolean('status')->default(1); // 1 para Ativo, 0 para Inativo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('veiculos');
    }
};
