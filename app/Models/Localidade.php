<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Localidade extends Model
{
    //
    //
     /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

     use HasFactory;

     protected $table = 'localidades';

    protected $fillable = [
        'uf',
        'municipio',
        'descricao',
        'status',

    ];
}
