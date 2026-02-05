<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Logistica extends Model
{
    use HasFactory;

    // Nome da tabela (seguindo o padrão plural do Laravel)
    protected $table = 'logisticas';

    // Campos que podem ser preenchidos via formulário
    protected $fillable = [
        'frota_id', 
        'funcionario_id', 
        'cultivar_id', 
        'localidade_id', 
        'qtde_bags', 
        'data_saida', 
        'data_chegada', // Importante para o "Check-in" que discutimos
        'observacoes_chegada',
        'status'        // 'Em Trânsito' ou 'Entregue'
    ];

    // Casts para tratar datas automaticamente como objetos Carbon
    protected $casts = [
        'data_saida' => 'datetime',
        'data_chegada' => 'datetime',
    ];

    /* |--------------------------------------------------------------------------
    | Relacionamentos (As conexões da carga)
    |--------------------------------------------------------------------------
    */

    // Qual veículo levou essa carga?
    public function frota()
    {
        return $this->belongsTo(Veiculo::class, 'frota_id');
    }

    // Quem foi o motorista (Funcionário)?
    public function motorista()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id');
    }

    // Qual batata está sendo levada?
    public function cultivar()
    {
        return $this->belongsTo(Cultivar::class, 'cultivar_id');
    }
    
    // De onde essa batata saiu? (A FK que você comentou)
    public function localidade()
    {
        return $this->belongsTo(Localidade::class, 'localidade_id');
    }

    public function veiculo()
{
    // O frota_id é a chave que liga a logística ao veículo
    return $this->belongsTo(Veiculo::class, 'frota_id');
}





}