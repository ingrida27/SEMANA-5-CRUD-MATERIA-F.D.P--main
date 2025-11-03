<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'tipo',
        'raca',
        'idade',
        'doencas',
        'observacoes',
        'tutor_id',
    ];

    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }

    public function consultas()
    {
        return $this->hasMany(Consulta::class);
    }
}
