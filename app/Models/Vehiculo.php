<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $fillable = ['cliente_id', 'placa', 'marca', 'modelo', 'foto'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
