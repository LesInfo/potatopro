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
    Schema::create('localidades', function (Blueprint $table) {
        $table->id();
        $table->string('uf', 2);
        $table->string('municipio');
        $table->text('descricao')->nullable();
        $table->tinyInteger('status')->default(1); // 1 = ativo, 0 = inativo
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('localidades');
        Schema::table('localidades', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
