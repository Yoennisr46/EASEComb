<?php

namespace App\Models;

use CodeIgniter\Model;

class tipoMovimientoModel extends Model
{
    protected $table            = 'tipo_movimiento';
    protected $primaryKey       = 'id_tipo_movimiento';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = ['nombre'];

    protected $validationRules = [
        'nombre' => 'required|max_length[100]|is_unique[tipo_movimiento.nombre,id_tipo_movimiento,{id_tipo_movimiento}]',
    ];

    protected $skipValidation = false;

    // ============================================================
    // Constantes de los tipos del MER
    // ============================================================
    public const ENTRADA_FINCIMEX = 1;
    public const CONSUMO          = 2;
    public const TRANSFERENCIA    = 3;

    public function getAll(): array
    {
        return $this->orderBy('nombre', 'ASC')->findAll();
    }
}