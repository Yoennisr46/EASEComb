<?php

namespace App\Models;

use CodeIgniter\Model;

class uebModel extends Model
{
    protected $table            = 'ueb';
    protected $primaryKey       = 'id_ueb';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;   // Baja lógica con 'activo'
    protected $protectFields    = true;

    protected $allowedFields = [
        'nombre_ueb',
        'codigo_reeup',
        'activo',
    ];

    protected $useTimestamps = false;

    // ============================================================
    // VALIDACIONES DECLARATIVAS
    // ============================================================
    protected $validationRules = [
        'nombre_ueb'    => 'required|min_length[3]|max_length[100]',
        'codigo_reeup'  => 'permit_empty|max_length[30]|is_unique[ueb.codigo_reeup,id_ueb,{id_ueb}]',
        'activo'        => 'permit_empty|in_list[0,1]',
    ];

    protected $validationMessages = [
        'nombre_ueb' => [
            'required'   => 'El nombre de la UEB es obligatorio.',
            'min_length' => 'El nombre debe tener al menos 3 caracteres.',
        ],
        'codigo_reeup' => [
            'is_unique' => 'Ya existe una UEB con ese código REEUP.',
        ],
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // ============================================================
    // HELPERS DE CONSULTA
    // ============================================================

    /**
     * UEB activas ordenadas por nombre (para selects de formularios).
     */
    public function getActivas(): array
    {
        return $this->where('activo', 1)
                    ->orderBy('nombre_ueb', 'ASC')
                    ->findAll();
    }

    /**
     * Listado con conteo de dependencias (para panel de administración).
     * Devuelve cada UEB con cuántos vehículos, choferes y tarjetas activas cuelgan.
     */
    public function getConConteos(): array
    {
        $db = \Config\Database::connect();

        return $db->table('ueb u')
            ->select('
                u.id_ueb,
                u.nombre_ueb,
                u.codigo_reeup,
                u.activo,
                (SELECT COUNT(*) FROM vehiculo v
                    WHERE v.id_ueb = u.id_ueb AND v.activo = 1)       AS total_vehiculos,
                (SELECT COUNT(*) FROM chofer c
                    WHERE c.id_ueb = u.id_ueb AND c.activo = 1)       AS total_choferes,
                (SELECT COUNT(*) FROM tarjeta t
                    WHERE t.id_ueb = u.id_ueb AND t.estado = "ACTIVA") AS total_tarjetas_activas
            ', false)
            ->orderBy('u.nombre_ueb', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Buscar por código REEUP.
     */
    public function buscarPorReeup(string $codigo): ?array
    {
        return $this->where('codigo_reeup', $codigo)->first();
    }

    /**
     * Devuelve un array asociativo con las dependencias activas de la UEB.
     * Se usa antes de desactivar para no dejar registros huérfanos.
     * Ejemplo de retorno:
     *   ['vehiculos' => 3, 'choferes' => 2, 'tarjetas' => 4, 'usuarios' => 1]
     */
    public function tieneDependencias(int $idUeb): array
    {
        $db = \Config\Database::connect();

        return [
            'vehiculos' => $db->table('vehiculo')
                              ->where('id_ueb', $idUeb)
                              ->where('activo', 1)
                              ->countAllResults(),
            'choferes'  => $db->table('chofer')
                              ->where('id_ueb', $idUeb)
                              ->where('activo', 1)
                              ->countAllResults(),
            'tarjetas'  => $db->table('tarjeta')
                              ->where('id_ueb', $idUeb)
                              ->where('estado', 'ACTIVA')
                              ->countAllResults(),
            'usuarios'  => $db->table('usuario')
                              ->where('id_ueb', $idUeb)
                              ->where('activo', 1)
                              ->countAllResults(),
        ];
    }

    /**
     * Desactivar la UEB solo si no tiene dependencias activas.
     * Devuelve ['ok' => bool, 'mensaje' => string].
     */
    public function desactivarSeguro(int $idUeb): array
    {
        $deps = $this->tieneDependencias($idUeb);
        $total = array_sum($deps);

        if ($total > 0) {
            $detalle = [];
            if ($deps['vehiculos']) $detalle[] = "{$deps['vehiculos']} vehículo(s)";
            if ($deps['choferes'])  $detalle[] = "{$deps['choferes']} chofer(es)";
            if ($deps['tarjetas'])  $detalle[] = "{$deps['tarjetas']} tarjeta(s) activa(s)";
            if ($deps['usuarios'])  $detalle[] = "{$deps['usuarios']} usuario(s)";

            return [
                'ok'      => false,
                'mensaje' => 'No se puede desactivar la UEB: aún tiene '
                             . implode(', ', $detalle) . ' asociados.',
            ];
        }

        $this->update($idUeb, ['activo' => 0]);
        return ['ok' => true, 'mensaje' => 'UEB desactivada correctamente.'];
    }
}