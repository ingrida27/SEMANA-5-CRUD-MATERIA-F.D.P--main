<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'consulta_id',
        'valor',
        'metodo_pagamento',
        'status',
    ];

    public function consulta()
    {
        return $this->belongsTo(Consulta::class);
    }
}
