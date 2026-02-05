<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Funcionario extends Model
{
    use HasFactory;

    protected $table = 'funcionarios';
    protected $casts = [
        'datacad' => 'date',
    ];

    protected $fillable = [
        'datacad',
        'cpf',
        'rg',
        'nome',
        'foto',
        'status',

    ];

    public function veiculos()
{
    return $this->hasMany(Veiculo::class, 'funcionario_id');
}


}
