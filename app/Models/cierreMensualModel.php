<?php

namespace App\Models;

use CodeIgniter\Model;

class cierreMensualModel extends Model
{
    protected $table            = 'cierre_mensual';
    protected $primaryKey       = 'id_cierre';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'id_ueb',
        'periodo',
        'fecha_cierre',
        'id_usuario_cierra',
        'estado',
        'observaciones',
    ];

    protected $useTimestamps = false;

    // ============================================================
    // VALIDACIONES DECLARATIVAS
    // ============================================================
    protected $validationRules = [
        'id_ueb'             => 'required|integer|is_not_unique[ueb.id_ueb]',
        'periodo'            => 'required|valid_date[Y-m-d]',
        'id_usuario_cierra'  => 'required|integer|is_not_unique[usuario.id_usuario]',
        'estado'             => 'permit_empty|in_list[ABIERTO,CERRADO]',
        'observaciones'      => 'permit_empty|max_length[1000]',
    ];

    protected $validationMessages = [
        'periodo' => [
            'required'   => 'Debe indicar el periodo (mes/año) a cerrar.',
            'valid_date' => 'El periodo debe ser una fecha válida (se normaliza al primer día del mes).',
        ],
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // ============================================================
    // CIERRE DEL PERIODO (operación central)
    // ============================================================

    /**
     * Cierra el periodo (mes/año) de una UEB.
     * Antes de cerrar verifica que no queden movimientos PENDIENTES
     * ni viajes abiertos, para garantizar la consistencia del SIEN.
     *
     * @param int         $idUeb           UEB a cerrar
     * @param string      $periodo         Fecha en formato Y-m-d (se normaliza al día 1)
     * @param int         $idUsuarioCierra Usuario que ejecuta el cierre
     * @param string|null $observaciones
     *
     * @return array ['ok' => bool, 'mensaje' => string, 'id_cierre' => ?int]
     */
    public function cerrar(int $idUeb, string $periodo, int $idUsuarioCierra, ?string $observaciones = null): array
    {
        // 1) Normalizar periodo al primer día del mes
        $periodo = $this->normalizarPeriodo($periodo);

        // 2) ¿Ya existe un cierre para esta UEB + periodo?
        $existente = $this->where('id_ueb', $idUeb)
                          ->where('periodo', $periodo)
                          ->first();
        if ($existente) {
            return [
                'ok'        => false,
                'mensaje'   => "Ya existe un cierre {$existente['estado']} para la UEB en el periodo {$periodo}.",
                'id_cierre' => (int) $existente['id_cierre'],
            ];
        }

        // 3) Verificar movimientos pendientes en el periodo para esa UEB
        $pendientes = $this->contarPendientes($idUeb, $periodo);
        if ($pendientes > 0) {
            return [
                'ok'        => false,
                'mensaje'   => "No se puede cerrar: hay {$pendientes} movimiento(s) en estado PENDIENTE que deben aprobarse o rechazarse primero.",
                'id_cierre' => null,
            ];
        }

        // 4) Verificar viajes abiertos (sin fecha_llegada) en el periodo
        $viajesAbiertos = $this->contarViajesAbiertos($idUeb, $periodo);
        if ($viajesAbiertos > 0) {
            return [
                'ok'        => false,
                'mensaje'   => "No se puede cerrar: hay {$viajesAbiertos} viaje(s) sin cerrar iniciados en el periodo.",
                'id_cierre' => null,
            ];
        }

        // 5) Insertar el cierre
        $idCierre = $this->insert([
            'id_ueb'            => $idUeb,
            'periodo'           => $periodo,
            'fecha_cierre'      => date('Y-m-d H:i:s'),
            'id_usuario_cierra' => $idUsuarioCierra,
            'estado'            => 'CERRADO',
            'observaciones'     => $observaciones,
        ]);

        return [
            'ok'        => (bool) $idCierre,
            'mensaje'   => $idCierre
                ? "Periodo {$periodo} cerrado correctamente para la UEB."
                : 'No se pudo registrar el cierre.',
            'id_cierre' => $idCierre ? (int) $idCierre : null,
        ];
    }

    /**
     * Reabre un cierre (excepción autorizada por Administrador).
     * Queda registrado en auditoría vía controlador.
     */
    public function reabrir(int $idCierre, string $motivo): bool
    {
        if (trim($motivo) === '') {
            throw new \RuntimeException('Debe indicar el motivo de la reapertura.');
        }
        $cierre = $this->find($idCierre);
        if (!$cierre) {
            throw new \RuntimeException('El cierre no existe.');
        }
        if ($cierre['estado'] === 'ABIERTO') {
            throw new \RuntimeException('El cierre ya está abierto.');
        }

        return $this->update($idCierre, [
            'estado'        => 'ABIERTO',
            'observaciones' => trim(($cierre['observaciones'] ?? '') . "\n[REABIERTO] " . $motivo),
        ]);
    }

    // ============================================================
    // CONSULTAS DE ESTADO Y VALIDACIÓN
    // ============================================================

    /**
     * ¿Está cerrado el periodo de esa UEB?
     * Otros modelos (movimiento, viaje, tarjeta) pueden consultarlo
     * para bloquear registros retroactivos.
     */
    public function estaCerrado(int $idUeb, string $periodo): bool
    {
        $periodo = $this->normalizarPeriodo($periodo);
        return $this->where('id_ueb', $idUeb)
                    ->where('periodo', $periodo)
                    ->where('estado', 'CERRADO')
                    ->countAllResults() > 0;
    }

    public function getUltimoCierre(?int $idUeb = null): ?array
    {
        $qb = $this->select('cierre_mensual.*, ueb.nombre_ueb, usuario.nombre_usuario AS cerrado_por')
                 ->join('ueb',     'ueb.id_ueb = cierre_mensual.id_ueb')
                 ->join('usuario', 'usuario.id_usuario = cierre_mensual.id_usuario_cierra', 'left')
                 ->orderBy('cierre_mensual.fecha_cierre', 'DESC')
                 ->limit(1);
        if ($idUeb !== null) {
            $qb->where('cierre_mensual.id_ueb', $idUeb);
        }
        return $qb->first();
    }

    public function getDelPeriodo(int $mes, int $anio, ?int $idUeb = null): array
    {
        $inicio = sprintf('%04d-%02d-01', $anio, $mes);
        $fin    = date('Y-m-t', strtotime($inicio));

        $qb = $this->select('cierre_mensual.*, ueb.nombre_ueb, usuario.nombre_usuario AS cerrado_por')
                 ->join('ueb',     'ueb.id_ueb = cierre_mensual.id_ueb')
                 ->join('usuario', 'usuario.id_usuario = cierre_mensual.id_usuario_cierra', 'left')
                 ->where('cierre_mensual.periodo >=', $inicio)
                 ->where('cierre_mensual.periodo <=', $fin)
                 ->orderBy('cierre_mensual.periodo', 'DESC');

        if ($idUeb !== null) {
            $qb->where('cierre_mensual.id_ueb', $idUeb);
        }
        return $qb->findAll();
    }

    // ============================================================
    // REPORTE 0009-08 — AGREGADOR DEL CIERRE
    // ============================================================

    /**
     * Devuelve todos los datos agregados de un cierre para generar
     * el reporte 0009-08 del SIEN: consumo, BC-3 y BC-4 del periodo.
     */
    public function getResumen(int $idCierre): array
    {
        $cierre = $this->select('cierre_mensual.*, ueb.nombre_ueb, ueb.codigo_reeup')
                       ->join('ueb', 'ueb.id_ueb = cierre_mensual.id_ueb')
                       ->where('cierre_mensual.id_cierre', $idCierre)
                       ->first();

        if (!$cierre) {
            throw new \RuntimeException('El cierre no existe.');
        }

        $fecha = $cierre['periodo'];           // Y-m-d (día 1)
        $mes   = (int) date('n', strtotime($fecha));
        $anio  = (int) date('Y', strtotime($fecha));
        $idUeb = (int) $cierre['id_ueb'];

        // Consumos del mes (Diesel vs Gasolina)
        $movModel = new movimientoCombustibleModel();
        $consumo  = $movModel->getConsumoMensual($mes, $anio, $idUeb);
        $porUeb   = $movModel->getPorUeb($mes, $anio);

        // Modelos SIEN BC-3 y BC-4
        $viajeModel = new viajeModel();
        $bc3 = $viajeModel->getParaBC3($mes, $anio, $idUeb);
        $bc4 = $viajeModel->getParaBC4($mes, $anio, $idUeb);

        return [
            'cierre'   => $cierre,
            'consumo'  => $consumo,       // ['litros'=>.., 'importe'=>.., 'por_tipo'=>[..]]
            'por_ueb'  => $porUeb,        // comparativa entre todas las UEB (opcional)
            'bc3'      => $bc3,           // resumen operaciones por vehículo
            'bc4'      => $bc4,           // demanda por municipio destino
        ];
    }

    // ============================================================
    // HELPERS PRIVADOS
    // ============================================================

    private function normalizarPeriodo(string $periodo): string
    {
        $ts = strtotime($periodo);
        if ($ts === false) {
            throw new \RuntimeException('Periodo inválido: ' . $periodo);
        }
        return date('Y-m-01', $ts);
    }

    private function contarPendientes(int $idUeb, string $periodo): int
    {
        $db  = \Config\Database::connect();
        $ini = $periodo;
        $fin = date('Y-m-t 23:59:59', strtotime($periodo));

        return $db->table('movimiento_combustible m')
            ->join('tarjeta t', 't.id_tarjeta = m.id_tarjeta')
            ->where('t.id_ueb', $idUeb)
            ->where('m.estado', 'PENDIENTE')
            ->where('m.fecha_hora >=', $ini . ' 00:00:00')
            ->where('m.fecha_hora <=', $fin)
            ->countAllResults();
    }

    private function contarViajesAbiertos(int $idUeb, string $periodo): int
    {
        $db  = \Config\Database::connect();
        $ini = $periodo;
        $fin = date('Y-m-t 23:59:59', strtotime($periodo));

        return $db->table('viaje')
            ->where('id_ueb', $idUeb)
            ->where('fecha_llegada', null)
            ->where('fecha_salida >=', $ini . ' 00:00:00')
            ->where('fecha_salida <=', $fin)
            ->countAllResults();
    }
}