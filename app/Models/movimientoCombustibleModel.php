<?php

namespace App\Models;

use CodeIgniter\Model;

class movimientoCombustibleModel extends Model
{
    protected $table            = 'movimiento_combustible';
    protected $primaryKey       = 'id_movimiento';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'fecha_hora',
        'id_tarjeta',
        'id_tipo_movimiento',
        'id_chofer',
        'id_tarjeta_destino',
        'litros',
        'importe',
        'kilometros_recorridos',
        'numero_viajes',
        'carga_transportada_t',
        'estado',
        'id_usuario_registra',
        'id_usuario_aprueba',
        'fecha_aprobacion',
        'observaciones',
    ];

    protected $useTimestamps = false;

    // ============================================================
    // VALIDACIONES DECLARATIVAS
    // ============================================================
    protected $validationRules = [
        'fecha_hora'           => 'required|valid_date',
        'id_tarjeta'           => 'required|integer|is_not_unique[tarjeta.id_tarjeta]',
        'id_tipo_movimiento'   => 'required|integer|is_not_unique[tipo_movimiento.id_tipo_movimiento]',
        'id_chofer'            => 'permit_empty|integer|is_not_unique[chofer.id_chofer]',
        'id_tarjeta_destino'   => 'permit_empty|integer|is_not_unique[tarjeta.id_tarjeta]',
        'litros'               => 'required|decimal|greater_than[0]',
        'importe'              => 'required|decimal|greater_than_equal_to[0]',
        'kilometros_recorridos'=> 'permit_empty|decimal|greater_than_equal_to[0]',
        'numero_viajes'        => 'permit_empty|integer|greater_than_equal_to[0]',
        'carga_transportada_t' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'estado'               => 'permit_empty|in_list[PENDIENTE,APROBADO,RECHAZADO]',
        'id_usuario_registra'  => 'required|integer|is_not_unique[usuario.id_usuario]',
        'id_usuario_aprueba'   => 'permit_empty|integer|is_not_unique[usuario.id_usuario]',
        'observaciones'        => 'permit_empty|max_length[1000]',
    ];

    protected $validationMessages = [
        'litros' => [
            'greater_than' => 'Los litros deben ser mayores que cero.',
        ],
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // ============================================================
    // REGISTRO CON FLUJO DE APROBACIÓN
    // ============================================================

    /**
     * Registra un movimiento en estado PENDIENTE.
     * NO toca saldos de la tarjeta: eso ocurre solo al aprobar.
     *
     * @return int|false ID del movimiento insertado, o false si falla.
     */
    public function registrar(array $datos)
    {
        // Regla: transferencia exige tarjeta destino distinta
        if ($this->esTipo($datos['id_tipo_movimiento'] ?? 0, 'Transferencia')) {
            if (empty($datos['id_tarjeta_destino'])) {
                throw new \RuntimeException('Una transferencia requiere tarjeta destino.');
            }
            if ((int) $datos['id_tarjeta_destino'] === (int) $datos['id_tarjeta']) {
                throw new \RuntimeException('La tarjeta destino no puede ser la misma que la origen.');
            }
        }

        // Regla: si es consumo/transferencia, verificar saldo suficiente
        $tipo = $this->nombreTipo((int) ($datos['id_tipo_movimiento'] ?? 0));
        if (in_array($tipo, ['Consumo', 'Transferencia'], true)) {
            $tarjetaModel = new tarjetaModel();
            $tarjeta = $tarjetaModel->find($datos['id_tarjeta']);
            if (!$tarjeta) {
                throw new \RuntimeException('La tarjeta origen no existe.');
            }
            if ((float) $tarjeta['saldo_litros'] < (float) $datos['litros']) {
                throw new \RuntimeException(
                    "Saldo insuficiente: la tarjeta tiene "
                    . number_format($tarjeta['saldo_litros'], 2) . " L y se intentan mover "
                    . number_format((float) $datos['litros'], 2) . " L."
                );
            }
        }

        $datos['estado'] = 'PENDIENTE';
        return $this->insert($datos);
    }

    // ============================================================
    // APROBACIÓN Y RECHAZO (solo Director General)
    // ============================================================

    /**
     * Aprueba un movimiento PENDIENTE y aplica efectos sobre saldos.
     */
    public function aprobar(int $idMovimiento, int $idUsuarioAprueba, ?string $observaciones = null): bool
    {
        $mov = $this->find($idMovimiento);
        if (!$mov) {
            throw new \RuntimeException('El movimiento no existe.');
        }
        if ($mov['estado'] !== 'PENDIENTE') {
            throw new \RuntimeException('Solo se pueden aprobar movimientos en estado PENDIENTE.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $tipo = $this->nombreTipo((int) $mov['id_tipo_movimiento']);
        $tarjetaModel = new tarjetaModel();

        switch ($tipo) {
            case 'Entrada FINCIMEX':
                // Suma litros e importe a la tarjeta
                $tarjeta = $tarjetaModel->find($mov['id_tarjeta']);
                $tarjetaModel->update($mov['id_tarjeta'], [
                    'saldo_litros'  => (float) $tarjeta['saldo_litros']  + (float) $mov['litros'],
                    'saldo_importe' => (float) $tarjeta['saldo_importe'] + (float) $mov['importe'],
                ]);
                break;

            case 'Consumo':
                $tarjeta = $tarjetaModel->find($mov['id_tarjeta']);
                $tarjetaModel->update($mov['id_tarjeta'], [
                    'saldo_litros'  => (float) $tarjeta['saldo_litros']  - (float) $mov['litros'],
                    'saldo_importe' => (float) $tarjeta['saldo_importe'] - (float) $mov['importe'],
                ]);
                break;

            case 'Transferencia':
                $origen  = $tarjetaModel->find($mov['id_tarjeta']);
                $destino = $tarjetaModel->find($mov['id_tarjeta_destino']);
                if (!$destino) {
                    $db->transRollback();
                    throw new \RuntimeException('La tarjeta destino de la transferencia no existe.');
                }
                $tarjetaModel->update($mov['id_tarjeta'], [
                    'saldo_litros'  => (float) $origen['saldo_litros']  - (float) $mov['litros'],
                    'saldo_importe' => (float) $origen['saldo_importe'] - (float) $mov['importe'],
                ]);
                $tarjetaModel->update($mov['id_tarjeta_destino'], [
                    'saldo_litros'  => (float) $destino['saldo_litros']  + (float) $mov['litros'],
                    'saldo_importe' => (float) $destino['saldo_importe'] + (float) $mov['importe'],
                ]);
                break;
        }

        $this->update($idMovimiento, [
            'estado'            => 'APROBADO',
            'id_usuario_aprueba'=> $idUsuarioAprueba,
            'fecha_aprobacion'  => date('Y-m-d H:i:s'),
            'observaciones'     => $observaciones ?? $mov['observaciones'],
        ]);

        $db->transComplete();

        return $db->transStatus();
    }

    /**
     * Rechaza un movimiento PENDIENTE. No toca saldos.
     */
    public function rechazar(int $idMovimiento, int $idUsuarioAprueba, string $motivo): bool
    {
        $mov = $this->find($idMovimiento);
        if (!$mov) {
            throw new \RuntimeException('El movimiento no existe.');
        }
        if ($mov['estado'] !== 'PENDIENTE') {
            throw new \RuntimeException('Solo se pueden rechazar movimientos en estado PENDIENTE.');
        }
        if (trim($motivo) === '') {
            throw new \RuntimeException('Debe indicar el motivo del rechazo.');
        }

        return $this->update($idMovimiento, [
            'estado'            => 'RECHAZADO',
            'id_usuario_aprueba'=> $idUsuarioAprueba,
            'fecha_aprobacion'  => date('Y-m-d H:i:s'),
            'observaciones'     => $motivo,
        ]);
    }

    /**
     * Aprueba varios movimientos en lote (útil para el dashboard).
     * @return array ['ok'=>int, 'errores'=>array]
     */
    public function aprobarLote(array $ids, int $idUsuarioAprueba): array
    {
        $resultado = ['ok' => 0, 'errores' => []];
        foreach ($ids as $id) {
            try {
                $this->aprobar((int) $id, $idUsuarioAprueba);
                $resultado['ok']++;
            } catch (\Throwable $e) {
                $resultado['errores'][] = "Mov #{$id}: " . $e->getMessage();
            }
        }
        return $resultado;
    }

    // ============================================================
    // CONSULTAS PARA EL DASHBOARD Y REPORTES
    // ============================================================

    public function getPendientes(): array
    {
        return $this->select('
                movimiento_combustible.*,
                t.numero_tarjeta,
                td.numero_tarjeta AS tarjeta_destino_numero,
                v.chapa,
                v.tipo_combustible,
                tm.nombre AS tipo_nombre,
                c.nombre_completo AS chofer_nombre,
                u.nombre_usuario AS registrado_por
            ')
            ->join('tarjeta t',           't.id_tarjeta = movimiento_combustible.id_tarjeta')
            ->join('tarjeta td',          'td.id_tarjeta = movimiento_combustible.id_tarjeta_destino', 'left')
            ->join('vehiculo v',          'v.id_vehiculo = t.id_vehiculo')
            ->join('tipo_movimiento tm',  'tm.id_tipo_movimiento = movimiento_combustible.id_tipo_movimiento')
            ->join('chofer c',            'c.id_chofer = movimiento_combustible.id_chofer', 'left')
            ->join('usuario u',           'u.id_usuario = movimiento_combustible.id_usuario_registra', 'left')
            ->where('movimiento_combustible.estado', 'PENDIENTE')
            ->orderBy('movimiento_combustible.fecha_hora', 'ASC')
            ->findAll();
    }

    /**
     * Consumo total del mes (Diesel + Gasolina) con desglose.
     * @return array ['litros'=>float, 'importe'=>float, 'por_tipo'=>[Diesel=>.., Gasolina=>..]]
     */
    public function getConsumoMensual(int $mes, int $anio, ?int $idUeb = null): array
    {
        $db = \Config\Database::connect();
        $qb = $db->table('movimiento_combustible m')
            ->select('v.tipo_combustible, SUM(m.litros) AS litros, SUM(m.importe) AS importe')
            ->join('tarjeta t',          't.id_tarjeta = m.id_tarjeta')
            ->join('vehiculo v',         'v.id_vehiculo = t.id_vehiculo')
            ->join('tipo_movimiento tm', 'tm.id_tipo_movimiento = m.id_tipo_movimiento')
            ->where('tm.nombre', 'Consumo')
            ->where('m.estado', 'APROBADO')
            ->where('MONTH(m.fecha_hora)', $mes)
            ->where('YEAR(m.fecha_hora)',  $anio)
            ->groupBy('v.tipo_combustible');

        if ($idUeb !== null) {
            $qb->where('t.id_ueb', $idUeb);
        }

        $rows = $qb->get()->getResultArray();

        $resultado = ['litros' => 0, 'importe' => 0, 'por_tipo' => ['Diesel' => 0, 'Gasolina' => 0]];
        foreach ($rows as $r) {
            $resultado['por_tipo'][$r['tipo_combustible']] = (float) $r['litros'];
            $resultado['litros']  += (float) $r['litros'];
            $resultado['importe'] += (float) $r['importe'];
        }
        return $resultado;
    }

    /**
     * Consumo por UEB del mes (para gráfico del dashboard).
     */
    public function getPorUeb(int $mes, int $anio): array
    {
        $db = \Config\Database::connect();
        return $db->table('movimiento_combustible m')
            ->select('u.id_ueb, u.nombre_ueb, SUM(m.litros) AS litros, SUM(m.importe) AS importe')
            ->join('tarjeta t',          't.id_tarjeta = m.id_tarjeta')
            ->join('ueb u',              'u.id_ueb = t.id_ueb')
            ->join('tipo_movimiento tm', 'tm.id_tipo_movimiento = m.id_tipo_movimiento')
            ->where('tm.nombre', 'Consumo')
            ->where('m.estado', 'APROBADO')
            ->where('MONTH(m.fecha_hora)', $mes)
            ->where('YEAR(m.fecha_hora)',  $anio)
            ->groupBy('u.id_ueb')
            ->orderBy('litros', 'DESC')
            ->get()->getResultArray();
    }

    /**
     * Rendimiento de un vehículo en el periodo (L/100 km o L/h).
     * Usa unidad_norma del propio vehículo para interpretar la norma.
     */
    public function getRendimientoPorVehiculo(int $idVehiculo, string $desde, string $hasta): array
    {
        $db = \Config\Database::connect();

        $row = $db->table('movimiento_combustible m')
            ->select('
                SUM(m.litros) AS litros,
                SUM(m.kilometros_recorridos) AS km
            ')
            ->join('tarjeta t',          't.id_tarjeta = m.id_tarjeta')
            ->join('tipo_movimiento tm', 'tm.id_tipo_movimiento = m.id_tipo_movimiento')
            ->where('t.id_vehiculo', $idVehiculo)
            ->where('tm.nombre', 'Consumo')
            ->where('m.estado', 'APROBADO')
            ->where('m.fecha_hora >=', $desde . ' 00:00:00')
            ->where('m.fecha_hora <=', $hasta . ' 23:59:59')
            ->get()->getRowArray();

        $litros = (float) ($row['litros'] ?? 0);
        $km     = (float) ($row['km']     ?? 0);

        $vehiculoModel = new vehiculoModel();
        $vehiculo = $vehiculoModel->find($idVehiculo);

        $rendimiento = 0;
        $desviacion  = 0;

        if ($km > 0 && $litros > 0) {
            if (($vehiculo['unidad_norma'] ?? 'L/100km') === 'L/100km') {
                $rendimiento = ($litros / $km) * 100;
            } else { // L/h → no hay base horaria, devolvemos L/km equivalente
                $rendimiento = $litros / $km;
            }
            if ($vehiculo['norma_consumo'] > 0) {
                $desviacion = (($rendimiento - $vehiculo['norma_consumo'])
                              / $vehiculo['norma_consumo']) * 100;
            }
        }

        return [
            'litros'      => $litros,
            'km'          => $km,
            'norma'       => (float) ($vehiculo['norma_consumo'] ?? 0),
            'unidad'      => $vehiculo['unidad_norma'] ?? 'L/100km',
            'rendimiento' => round($rendimiento, 2),
            'desviacion'  => round($desviacion, 2),
        ];
    }

    // ============================================================
    // HELPERS PRIVADOS
    // ============================================================

    private function esTipo(int $idTipo, string $nombre): bool
    {
        return $this->nombreTipo($idTipo) === $nombre;
    }

    private function nombreTipo(int $idTipo): string
    {
        $db = \Config\Database::connect();
        $row = $db->table('tipo_movimiento')
                  ->select('nombre')
                  ->where('id_tipo_movimiento', $idTipo)
                  ->get()->getRowArray();
        return $row['nombre'] ?? '';
    }
}