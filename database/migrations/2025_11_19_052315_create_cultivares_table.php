<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cultivares', function (Blueprint $table) {
            $table->id();
            $table->string('codref')->unique();   // código ou QRCode
            $table->string('nome');               // nome selecionado
            $table->text('descricao')->nullable();// descrição opcional
            $table->tinyInteger('status')->default(1); // 1 = ativo, 0 = inativo
            $table->string('imagem')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cultivares');
    }


};
