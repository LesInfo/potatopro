<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cultivar extends Model
{
    use HasFactory;

    protected $table = 'cultivares';

    protected $fillable = [
        'codref',
        'nome',
        'descricao',
        'status',
    ];

    public function colheitas(): HasMany
    {
        // Certifique-se de que o Model Colheita existe e a FK está correta
        return $this->hasMany(Colheita::class, 'cultivar_id');
    }
}
