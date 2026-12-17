<?php

namespace App\Models;

use CodeIgniter\Model;

class tarjetaModel extends Model
{
    protected $table            = 'tarjeta';
    protected $primaryKey       = 'id_tarjeta';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'numero_tarjeta',
        'id_vehiculo',
        'id_ueb',
        'estado',
        'saldo_litros',
        'saldo_importe',
        // NO incluir 'tarjeta_activa': es columna generada (GENERATED ALWAYS)
    ];
}