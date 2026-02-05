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
        /*
        Schema::create('funcionarios', function (Blueprint $table) {
            $table->id();
            $table->string('datacad');
            $table->string('cpf');
            $table->string('rg');
            $table->string('nome');
            $table->string('foto')->nullable();
            $table->tinyInteger('status')->default(1); // 1 = ativo, 0 = inativo*/
            /* $table->string('num-pis');
            $table->string('data-admissao');
            $table->string('data-demissao');
            $table->string('cargo');
            $table->string('departamento');
            $table->string('comissao');
            $table->string('salario');
            $table->timestamps();

        }); */
        Schema::create('funcionarios', function (Blueprint $table) {
            $table->id();
            $table->date('datacad');
            $table->string('cpf', 14)->unique()->change();
            $table->string('rg', 20)->nullable();
            $table->string('nome');
            $table->string('foto')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();

        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funcionarios');
    }
};
