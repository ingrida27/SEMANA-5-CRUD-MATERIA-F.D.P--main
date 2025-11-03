<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    use HasFactory;

    protected $fillable = [
        'animal_id',
        'veterinario_id',
        'data_consulta',
        'descricao',
        'tratamento',
    ];

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }

    public function veterinario()
    {
        return $this->belongsTo(\App\Models\User::class, 'veterinario_id');
    }

    public function pagamento()
    {
        return $this->hasOne(Pagamento::class);
    }
}
