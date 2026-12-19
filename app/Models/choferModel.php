<?php

namespace App\Models;

use CodeIgniter\Model;

class choferModel extends Model
{
    protected $table            = 'chofer';
    protected $primaryKey       = 'id_chofer';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;   // Eliminación física controlada por viajes y movimientos históricos
    protected $protectFields    = true;

    protected $allowedFields = [
        'nombre_completo',
        'carnet_identidad',
        'licencia_conduccion',
        'id_ueb',
        'activo',
    ];

    // El MER no define columnas de auditoría temporal
    protected $useTimestamps = false;

    // ============================================================
    // VALIDACIONES DECLARATIVAS (aplican en insert y update)
    // ============================================================
    protected $validationRules = [
        'nombre_completo'    => 'required|min_length[3]|max_length[150]',
        'carnet_identidad'   => 'required|regex_match[/^[0-9]{11}$/]|is_unique[chofer.carnet_identidad,id_chofer,{id_chofer}]',
        'licencia_conduccion'=> 'permit_empty|max_length[30]',
        'id_ueb'             => 'permit_empty|integer|is_not_unique[ueb.id_ueb]',
        'activo'             => 'permit_empty|in_list[0,1]',
    ];

    protected $validationMessages = [
        'carnet_identidad' => [
            'is_unique' => 'Ya existe un chofer registrado con ese carnet de identidad.',
        ],
        'id_ueb' => [
            'is_not_unique' => 'La UEB seleccionada no existe.',
        ],
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // ============================================================
    // HELPERS DE CONSULTA
    // ============================================================

    /**
     * Choferes activos ordenados por nombre.
     */
    public function getActivos(): array
    {
        return $this->where('activo', 1)
                    ->orderBy('nombre_completo', 'ASC')
                    ->findAll();
    }

    /**
     * Choferes con el nombre de su UEB (para tablas y reportes BC-3).
     */
    public function getConUeb(): array
    {
        return $this->select('chofer.*, ueb.nombre_ueb')
                    ->join('ueb', 'ueb.id_ueb = chofer.id_ueb', 'left')
                    ->orderBy('chofer.nombre_completo', 'ASC')
                    ->findAll();
    }

    /**
     * Buscar un chofer por su carnet de identidad.
     */
    public function buscarPorCarnet(string $carnet): ?array
    {
        return $this->where('carnet_identidad', $carnet)->first();
    }

    /**
     * Choferes activos que NO tienen viajes abiertos (sin fecha_llegada).
     * Útil para el formulario de asignación de viajes.
     */
    public function getDisponibles(): array
    {
        $db = \Config\Database::connect();

        return $db->table('chofer c')
            ->select('c.id_chofer, c.nombre_completo, c.carnet_identidad')
            ->where('c.activo', 1)
            ->where('c.id_chofer NOT IN (
                SELECT id_chofer FROM viaje
                WHERE fecha_llegada IS NULL AND id_chofer IS NOT NULL
            )', null, false)
            ->orderBy('c.nombre_completo', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Cantidad de viajes realizados por un chofer (para reportes de rendimiento).
     */
    public function contarViajes(int $idChofer): int
    {
        $db = \Config\Database::connect();
        return $db->table('viaje')
                  ->where('id_chofer', $idChofer)
                  ->countAllResults();
    }
}