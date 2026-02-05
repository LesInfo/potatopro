<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colheita extends Model
{
    // Dentro da class Colheita extends Model
protected $table = 'colheitas'; // Garante que use a tabela nova

protected $fillable = [
    'funcionario_id', 'localidade_id', 'cultivar_id', 'data_cadastro',
    'hora_inicial','hora_final', 'qtde_sacas', 'valor_saca', 'valor_total_sacas',
    'qtde_total_bags', 'total_sacas_sobra', 'status'
];


public function funcionario() {
    return $this->belongsTo(Funcionario::class, 'funcionario_id');
}

public function localidade() {
    return $this->belongsTo(Localidade::class, 'localidade_id');
}

public function cultivar() {
    return $this->belongsTo(Cultivar::class, 'cultivar_id');
}

}
