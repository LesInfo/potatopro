<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    //
    use HasFactory;

    // 1. Informa ao Laravel que este Model usa a tabela 'frotas'
    protected $table = 'frotas';

    // 2. Permite o preenchimento em massa (Mass Assignment)
    // Esses nomes devem ser IDENTICOS aos da sua migration e aos 'name' do seu formulário
    protected $fillable = [
        'placa', 
        'chassi', 
        'marca', 
        'modelo', 
        'tipo_veiculo', 
        'capacidade_kg', 
        'cor', 
       // 'proprietario', 
        'funcionario_id', 
        'data_cadastro', 
        'status'
    ];

    // 3. Relacionamento: Um veículo pode ter muitas logísticas (entregas)
    // Isso é o que permite usar o withCount('logisticas') no Controller
    public function logisticas()
    {
        return $this->hasMany(Logistica::class, 'frota_id');
        
    }

    public function funcionario()
{
    return $this->belongsTo(Funcionario::class, 'funcionario_id');
}



}
