<?php

namespace App\Models;

use CodeIgniter\Model;

class vehiculoModel extends Model
{
    protected $table            = 'vehiculo';
    protected $primaryKey       = 'id_vehiculo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'chapa',
        'tipo_vehiculo',
        'capacidad_t',
        'marca',
        'modelo',
        'anno',
        'estado_tecnico',
        'tipo_combustible',
        'norma_consumo',
        'unidad_norma',
        'id_ueb',
        'activo',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'chapa'            => 'required|alpha_numeric|max_length[15]|is_unique[vehiculo.chapa,id_vehiculo,{id_vehiculo}]',
        'tipo_combustible' => 'required|in_list[Diesel,Gasolina]',
        'norma_consumo'    => 'required|decimal|greater_than[0]',
        'unidad_norma'     => 'permit_empty|in_list[L/100km,L/h]',
        'estado_tecnico'   => 'permit_empty|in_list[Bueno,Regular,Malo]',
        'id_ueb'           => 'required|integer|is_not_unique[ueb.id_ueb]',
        'anno'             => 'permit_empty|integer|greater_than[1900]|less_than_equal_to[2100]',
        'tipo_vehiculo'    => 'permit_empty|max_length[50]',
        'marca'            => 'permit_empty|max_length[50]',
        'modelo'           => 'permit_empty|max_length[50]',
        'activo'           => 'permit_empty|in_list[0,1]',
    ];

    protected $validationMessages = [
        'chapa' => [
            'is_unique' => 'Ya existe un vehículo con esa chapa.',
        ],
        'norma_consumo' => [
            'greater_than' => 'La norma de consumo debe ser mayor que cero.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // ============================================================
    // HELPERS
    // ============================================================

    public function getActivos(): array
    {
        return $this->where('activo', 1)
                    ->orderBy('chapa', 'ASC')
                    ->findAll();
    }

    public function getConUeb(): array
    {
        return $this->select('vehiculo.*, ueb.nombre_ueb')
                    ->join('ueb', 'ueb.id_ueb = vehiculo.id_ueb', 'left')
                    ->orderBy('vehiculo.chapa', 'ASC')
                    ->findAll();
    }

    /**
     * Vehículos activos SIN tarjeta ACTIVA asignada.
     * Usado en el formulario de creación de tarjeta.
     */
    public function getSinTarjetaActiva(): array
    {
        $db = \Config\Database::connect();
        return $db->table('vehiculo v')
            ->select('v.id_vehiculo, v.chapa, v.tipo_combustible')
            ->where('v.activo', 1)
            ->where('v.id_vehiculo NOT IN (
                SELECT id_vehiculo FROM tarjeta WHERE estado = "ACTIVA"
            )', null, false)
            ->orderBy('v.chapa', 'ASC')
            ->get()->getResultArray();
    }
}