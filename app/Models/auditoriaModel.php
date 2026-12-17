<?php

namespace App\Models;

use CodeIgniter\Model;

class auditoriaModel extends Model
{
    protected $table            = 'auditoria';
    protected $primaryKey       = 'id_log';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'id_usuario',
        'accion',
        'tabla_afectada',
        'detalles',
        // fecha_hora usa DEFAULT CURRENT_TIMESTAMP en el SQL
    ];

    protected $useTimestamps = false;

    // ============================================================
    // VALIDACIONES DECLARATIVAS
    // ============================================================
    protected $validationRules = [
        'id_usuario'     => 'required|integer|is_not_unique[usuario.id_usuario]',
        'accion'         => 'required|max_length[50]',
        'tabla_afectada' => 'required|max_length[50]',
        'detalles'       => 'permit_empty',
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // NOTA IMPORTANTE:
    // Esta tabla es de EVIDENCIA FORENSE. Nunca debe exponerse
    // update() ni delete() desde controladores. Solo insert().
    // Si en algún momento se necesita "borrar auditoría antigua",
    // hacerlo por política de retención en BD, no por aplicación.

    // ============================================================
    // REGISTRO DE ACCIÓN
    // ============================================================

    /**
     * Registra una acción de usuario en la auditoría.
     *
     * @param int               $idUsuario
     * @param string            $accion         Ej: 'INSERT','UPDATE','DELETE','LOGIN','APPROVE','REJECT'
     * @param string            $tablaAfectada
     * @param array|string|null $detalles       Array se serializa a JSON
     *
     * @return int|false
     */
    public function registrar(int $idUsuario, string $accion, string $tablaAfectada, $detalles = null)
    {
        if (is_array($detalles) || is_object($detalles)) {
            $detalles = json_encode($detalles, JSON_UNESCAPED_UNICODE);
        }

        return $this->insert([
            'id_usuario'     => $idUsuario,
            'accion'         => strtoupper($accion),
            'tabla_afectada' => $tablaAfectada,
            'detalles'       => $detalles,
        ]);
    }

    /**
     * Alias corto de registrar() — preferencia de estilo.
     */
    public function auditar(int $idUsuario, string $accion, string $tablaAfectada, $detalles = null)
    {
        return $this->registrar($idUsuario, $accion, $tablaAfectada, $detalles);
    }

    // ============================================================
    // CONSULTAS PARA EL PANEL DE AUDITORÍA
    // ============================================================

    /**
     * Últimas N acciones registradas, con nombre del usuario.
     */
    public function getRecientes(int $limite = 20): array
    {
        return $this->select('auditoria.*, usuario.nombre_usuario, rol.nombre_rol')
                    ->join('usuario', 'usuario.id_usuario = auditoria.id_usuario', 'left')
                    ->join('rol',     'rol.id_rol = usuario.id_rol', 'left')
                    ->orderBy('auditoria.fecha_hora', 'DESC')
                    ->limit($limite)
                    ->findAll();
    }

    public function getPorUsuario(int $idUsuario, int $limite = 100): array
    {
        return $this->where('id_usuario', $idUsuario)
                    ->orderBy('fecha_hora', 'DESC')
                    ->limit($limite)
                    ->findAll();
    }

    public function getPorTabla(string $tabla, int $limite = 100): array
    {
        return $this->where('tabla_afectada', $tabla)
                    ->orderBy('fecha_hora', 'DESC')
                    ->limit($limite)
                    ->findAll();
    }

    /**
     * Búsqueda con filtros combinables. Todos opcionales.
     *
     * @param array $filtros [
     *   'desde'   => 'Y-m-d',
     *   'hasta'   => 'Y-m-d',
     *   'accion'  => 'INSERT|UPDATE|DELETE|...',
     *   'tabla'   => 'tarjeta|movimiento_combustible|...',
     *   'usuario' => id_usuario (int)
     * ]
     */
    public function buscar(array $filtros = [], int $limite = 200): array
    {
        $qb = $this->select('auditoria.*, usuario.nombre_usuario, rol.nombre_rol')
                   ->join('usuario', 'usuario.id_usuario = auditoria.id_usuario', 'left')
                   ->join('rol',     'rol.id_rol = usuario.id_rol', 'left');

        if (!empty($filtros['desde']))   $qb->where('auditoria.fecha_hora >=', $filtros['desde'] . ' 00:00:00');
        if (!empty($filtros['hasta']))   $qb->where('auditoria.fecha_hora <=', $filtros['hasta'] . ' 23:59:59');
        if (!empty($filtros['accion']))  $qb->where('auditoria.accion',         strtoupper($filtros['accion']));
        if (!empty($filtros['tabla']))   $qb->where('auditoria.tabla_afectada', $filtros['tabla']);
        if (!empty($filtros['usuario'])) $qb->where('auditoria.id_usuario',     (int) $filtros['usuario']);

        return $qb->orderBy('auditoria.fecha_hora', 'DESC')
                  ->limit($limite)
                  ->findAll();
    }

    /**
     * Acciones presentes en la tabla (para poblar el <select> del filtro).
     */
    public function getAccionesDisponibles(): array
    {
        $db = \Config\Database::connect();
        $rows = $db->table('auditoria')
                   ->select('accion')
                   ->distinct()
                   ->orderBy('accion', 'ASC')
                   ->get()->getResultArray();
        return array_column($rows, 'accion');
    }

    /**
     * Tablas afectadas presentes (para otro <select> del filtro).
     */
    public function getTablasAfectadas(): array
    {
        $db = \Config\Database::connect();
        $rows = $db->table('auditoria')
                   ->select('tabla_afectada')
                   ->distinct()
                   ->orderBy('tabla_afectada', 'ASC')
                   ->get()->getResultArray();
        return array_column($rows, 'tabla_afectada');
    }
}