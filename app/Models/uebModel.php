<?php

namespace App\Models;

use CodeIgniter\Model;

class uebModel extends Model
{
    protected $table            = 'ueb';
    protected $primaryKey       = 'id_ueb';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;   // Eliminación física controlada por dependencias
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
    /**
     * Elimina físicamente la UEB solo si no existen referencias en tablas dependientes.
     */
    public function eliminarSeguro(int $idUeb): array
    {
        $db = \\Config\\Database::connect();
        $tablas = [
            'vehiculo' => 'vehículos',
            'chofer' => 'choferes',
            'tarjeta' => 'tarjetas',
            'usuario' => 'usuarios',
            'viaje' => 'viajes',
            'cierre_mensual' => 'cierres mensuales',
        ];
        $dependencias = [];
        foreach ($tablas as $tabla => $etiqueta) {
            $total = $db->table($tabla)->where('id_ueb', $idUeb)->countAllResults();
            if ($total > 0) $dependencias[] = $total . ' ' . $etiqueta;
        }
        if ($dependencias) {
            return ['ok' => false, 'mensaje' => 'No se puede eliminar la UEB: tiene asociados ' . implode(', ', $dependencias) . '.'];
        }
        $ok = $this->delete($idUeb);
        return ['ok' => (bool) $ok, 'mensaje' => $ok ? 'UEB eliminada correctamente.' : 'No fue posible eliminar la UEB.'];
    }
}