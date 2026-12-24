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
        'id_vehiculo',
        'id_tipo_movimiento',
        'tipo_combustible',
        'id_chofer',
        'id_tarjeta_destino',
        'id_viaje',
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
        'id_vehiculo'          => 'permit_empty|integer|is_not_unique[vehiculo.id_vehiculo]',
        'id_tipo_movimiento'   => 'required|integer|is_not_unique[tipo_movimiento.id_tipo_movimiento]',
        'tipo_combustible'      => 'required|in_list[Diesel,Gasolina]',
        'id_chofer'            => 'permit_empty|integer|is_not_unique[chofer.id_chofer]',
        'id_tarjeta_destino'   => 'permit_empty|integer|is_not_unique[tarjeta.id_tarjeta]',
        'id_viaje'             => 'permit_empty|integer|is_not_unique[viaje.id_viaje]',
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
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $tipoMovimiento = $this->nombreTipo((int) ($datos['id_tipo_movimiento'] ?? 0));
            if (!in_array($tipoMovimiento, ['Entrada FINCIMEX', 'Consumo', 'Transferencia'], true)) {
                throw new \RuntimeException('El tipo de movimiento seleccionado no es válido.');
            }

            $tipoCombustible = (string) ($datos['tipo_combustible'] ?? '');
            if (!in_array($tipoCombustible, ['Diesel', 'Gasolina'], true)) {
                throw new \RuntimeException('Debe especificar si el combustible es Diésel o Gasolina.');
            }

            $idTarjetaOrigen = (int) ($datos['id_tarjeta'] ?? 0);
            // Serializa el registro del movimiento con la solicitud de desvinculación.
            $db->query('SELECT id_tarjeta FROM tarjeta WHERE id_tarjeta = ? FOR UPDATE', [$idTarjetaOrigen]);

            $origen = $this->datosTarjeta($idTarjetaOrigen);
            if (!$origen || $origen['estado'] !== 'ACTIVA') {
                throw new \RuntimeException('La tarjeta origen no existe o no está activa.');
            }
            if ($origen['id_vehiculo'] === null || $origen['tipo_combustible'] !== $tipoCombustible) {
                throw new \RuntimeException('La tarjeta debe estar vinculada a un vehículo del mismo tipo de combustible.');
            }

            // Conserva la asociación histórica aunque la tarjeta se desvincule más adelante.
            $datos['id_vehiculo'] = (int) $origen['id_vehiculo'];
            if ($this->tieneSolicitudDesvinculacionPendiente($idTarjetaOrigen)) {
                throw new \RuntimeException('La tarjeta tiene una solicitud de desvinculación pendiente. No se pueden registrar nuevos movimientos hasta que el Director decida.');
            }

            if ($tipoMovimiento !== 'Consumo') {
                $datos['id_chofer'] = null;
                $datos['kilometros_recorridos'] = null;
                $datos['numero_viajes'] = 0;
                $datos['carga_transportada_t'] = 0;
            }
            if ($tipoMovimiento !== 'Transferencia') $datos['id_tarjeta_destino'] = null;
            unset($datos['id_viaje']);

            if ($tipoMovimiento === 'Transferencia') {
                if (empty($datos['id_tarjeta_destino'])) {
                    throw new \RuntimeException('Una transferencia requiere tarjeta destino.');
                }
                $idTarjetaDestino = (int) $datos['id_tarjeta_destino'];
                if ($idTarjetaDestino === $idTarjetaOrigen) {
                    throw new \RuntimeException('La tarjeta destino no puede ser la misma que la origen.');
                }

                $db->query('SELECT id_tarjeta FROM tarjeta WHERE id_tarjeta = ? FOR UPDATE', [$idTarjetaDestino]);
                $destino = $this->datosTarjeta($idTarjetaDestino);
                if (!$destino || $destino['estado'] !== 'ACTIVA') {
                    throw new \RuntimeException('La tarjeta destino no existe o no está activa.');
                }
                if ($this->tieneSolicitudDesvinculacionPendiente($idTarjetaDestino)) {
                    throw new \RuntimeException('La tarjeta destino tiene una solicitud de desvinculación pendiente y no puede recibir transferencias.');
                }
                if ($destino['tipo_combustible'] !== $tipoCombustible) {
                    throw new \RuntimeException('No se puede transferir combustible entre tarjetas de distinto tipo (Diésel/Gasolina).');
                }
            }

            if (in_array($tipoMovimiento, ['Consumo', 'Transferencia'], true)
                && (float) $origen['saldo_litros'] < (float) $datos['litros']) {
                throw new \RuntimeException(
                    'Saldo insuficiente: la tarjeta tiene '
                    . number_format((float) $origen['saldo_litros'], 2) . ' L y se intentan mover '
                    . number_format((float) $datos['litros'], 2) . ' L.'
                );
            }

            $datos['estado'] = 'PENDIENTE';
            $idMovimiento = $this->insert($datos, true);
            if (!$idMovimiento || !$db->transStatus()) {
                $errores = $this->errors();
                $mensaje = $errores
                    ? implode(' ', array_values($errores))
                    : 'No se pudo registrar el movimiento.';
                throw new \RuntimeException($mensaje);
            }

            $db->transCommit();
            return (int) $idMovimiento;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    public function aprobar(int $idMovimiento, int $idUsuarioAprueba, ?string $observaciones = null): bool
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Bloquea el movimiento para impedir que dos autorizadores apliquen
            // dos veces el mismo saldo al hacer clic casi simultáneamente.
            $mov = $db->query(
                'SELECT * FROM movimiento_combustible WHERE id_movimiento = ? FOR UPDATE',
                [$idMovimiento]
            )->getRowArray();

            if (!$mov) throw new \RuntimeException('El movimiento no existe.');
            if ($mov['estado'] !== 'PENDIENTE') {
                throw new \RuntimeException('Solo se pueden aprobar movimientos en estado PENDIENTE.');
            }

            $tipoMovimiento = $this->nombreTipo((int) $mov['id_tipo_movimiento']);
            $tipoCombustible = (string) ($mov['tipo_combustible'] ?? '');
            if (!in_array($tipoCombustible, ['Diesel', 'Gasolina'], true)) {
                throw new \RuntimeException('El movimiento no tiene un tipo de combustible válido.');
            }

            // Bloquea las tarjetas en orden ascendente para evitar dobles cargos
            // y reducir el riesgo de interbloqueos en transferencias concurrentes.
            $idsTarjetas = [(int) $mov['id_tarjeta']];
            if ($tipoMovimiento === 'Transferencia') {
                if (empty($mov['id_tarjeta_destino'])) {
                    throw new \RuntimeException('La transferencia no tiene tarjeta destino.');
                }
                $idsTarjetas[] = (int) $mov['id_tarjeta_destino'];
            }
            $idsTarjetas = array_values(array_unique($idsTarjetas));
            sort($idsTarjetas, SORT_NUMERIC);
            foreach ($idsTarjetas as $idTarjetaBloqueo) {
                $db->query(
                    'SELECT id_tarjeta FROM tarjeta WHERE id_tarjeta = ? FOR UPDATE',
                    [$idTarjetaBloqueo]
                );
            }

            $origen = $this->datosTarjeta((int) $mov['id_tarjeta']);
            if (!$origen || $origen['estado'] !== 'ACTIVA' || $origen['id_vehiculo'] === null) {
                throw new \RuntimeException('La tarjeta origen ya no está activa o vinculada a un vehículo.');
            }
            if ($origen['tipo_combustible'] !== $tipoCombustible) {
                throw new \RuntimeException('El combustible de la tarjeta origen cambió y no coincide con el movimiento. No se aplicó el saldo.');
            }
            if ($this->tieneSolicitudDesvinculacionPendiente((int) $mov['id_tarjeta'])) {
                throw new \RuntimeException('La tarjeta origen tiene una solicitud de desvinculación pendiente. El Director debe decidir primero.');
            }

            $tarjetaModel = new tarjetaModel();
            $litros = (float) $mov['litros'];
            $importe = (float) $mov['importe'];

            switch ($tipoMovimiento) {
                case 'Entrada FINCIMEX':
                    if (!$tarjetaModel->update($mov['id_tarjeta'], [
                        'saldo_litros' => (float) $origen['saldo_litros'] + $litros,
                        'saldo_importe' => (float) $origen['saldo_importe'] + $importe,
                    ])) throw new \RuntimeException('No se pudo actualizar el saldo de la tarjeta.');
                    break;

                case 'Consumo':
                    if ((float) $origen['saldo_litros'] < $litros) {
                        throw new \RuntimeException('Saldo insuficiente al aprobar: la tarjeta ya no dispone de los litros solicitados.');
                    }
                    if (!$tarjetaModel->update($mov['id_tarjeta'], [
                        'saldo_litros' => round((float) $origen['saldo_litros'] - $litros, 2),
                        'saldo_importe' => round((float) $origen['saldo_importe'] - $importe, 2),
                    ])) throw new \RuntimeException('No se pudo descontar el saldo de la tarjeta.');
                    break;

                case 'Transferencia':
                    $destino = $this->datosTarjeta((int) $mov['id_tarjeta_destino']);
                    if (!$destino || $destino['estado'] !== 'ACTIVA' || $destino['id_vehiculo'] === null) {
                        throw new \RuntimeException('La tarjeta destino ya no está activa o vinculada a un vehículo.');
                    }
                    if ($destino['tipo_combustible'] !== $tipoCombustible) {
                        throw new \RuntimeException('No se puede completar la transferencia: las tarjetas no usan el mismo combustible.');
                    }
                    if ($this->tieneSolicitudDesvinculacionPendiente((int) $mov['id_tarjeta_destino'])) {
                        throw new \RuntimeException('La tarjeta destino tiene una solicitud de desvinculación pendiente.');
                    }
                    if ((float) $origen['saldo_litros'] < $litros) {
                        throw new \RuntimeException('Saldo insuficiente al aprobar la transferencia.');
                    }
                    if (!$tarjetaModel->update($mov['id_tarjeta'], [
                        'saldo_litros' => round((float) $origen['saldo_litros'] - $litros, 2),
                        'saldo_importe' => round((float) $origen['saldo_importe'] - $importe, 2),
                    ])) throw new \RuntimeException('No se pudo descontar el saldo de la tarjeta origen.');
                    if (!$tarjetaModel->update($mov['id_tarjeta_destino'], [
                        'saldo_litros' => round((float) $destino['saldo_litros'] + $litros, 2),
                        'saldo_importe' => round((float) $destino['saldo_importe'] + $importe, 2),
                    ])) throw new \RuntimeException('No se pudo acreditar el saldo de la tarjeta destino.');
                    break;

                default:
                    throw new \RuntimeException('Tipo de movimiento no reconocido.');
            }

            if (!$this->update($idMovimiento, [
                'estado' => 'APROBADO',
                'id_usuario_aprueba' => $idUsuarioAprueba,
                'fecha_aprobacion' => date('Y-m-d H:i:s'),
                'observaciones' => $observaciones ?? $mov['observaciones'],
            ])) throw new \RuntimeException('No se pudo actualizar el estado del movimiento.');

            if (!$db->transStatus()) throw new \RuntimeException('La operación no pudo confirmarse en la base de datos.');
            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    public function rechazar(int $idMovimiento, int $idUsuarioAprueba, string $motivo): bool
    {
        if (trim($motivo) === '') {
            throw new \RuntimeException('Debe indicar el motivo del rechazo.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $mov = $db->query(
                'SELECT id_movimiento, estado FROM movimiento_combustible WHERE id_movimiento = ? FOR UPDATE',
                [$idMovimiento]
            )->getRowArray();

            if (!$mov) throw new \RuntimeException('El movimiento no existe.');
            if ($mov['estado'] !== 'PENDIENTE') {
                throw new \RuntimeException('Solo se pueden rechazar movimientos en estado PENDIENTE.');
            }

            $ok = $this->update($idMovimiento, [
                'estado' => 'RECHAZADO',
                'id_usuario_aprueba' => $idUsuarioAprueba,
                'fecha_aprobacion' => date('Y-m-d H:i:s'),
                'observaciones' => trim($motivo),
            ]);
            if (!$ok || !$db->transStatus()) {
                throw new \RuntimeException('No se pudo registrar el rechazo del movimiento.');
            }

            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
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
                v.tipo_combustible AS vehiculo_tipo_combustible,
                tm.nombre AS tipo_nombre,
                c.nombre_completo AS chofer_nombre,
                u.nombre_usuario AS registrado_por
            ')
            ->join('tarjeta t',           't.id_tarjeta = movimiento_combustible.id_tarjeta')
            ->join('tarjeta td',          'td.id_tarjeta = movimiento_combustible.id_tarjeta_destino', 'left')
            ->join('vehiculo v',          'v.id_vehiculo = movimiento_combustible.id_vehiculo', 'left')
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
            ->select('m.tipo_combustible, SUM(m.litros) AS litros, SUM(m.importe) AS importe')
            ->join('tarjeta t',          't.id_tarjeta = m.id_tarjeta')
            ->join('tipo_movimiento tm', 'tm.id_tipo_movimiento = m.id_tipo_movimiento')
            ->where('tm.nombre', 'Consumo')
            ->where('m.estado', 'APROBADO')
            ->where('MONTH(m.fecha_hora)', $mes)
            ->where('YEAR(m.fecha_hora)',  $anio)
            ->groupBy('m.tipo_combustible');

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
            ->where('m.id_vehiculo', $idVehiculo)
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

    /**
     * Datos actuales de una tarjeta y combustible del vehículo asociado.
     */
    /**
     * Impide nuevas operaciones sobre una tarjeta mientras el Director decide
     * una solicitud de desvinculación iniciada por el Director Técnico.
     */
    private function tieneSolicitudDesvinculacionPendiente(int $idTarjeta): bool
    {
        return \Config\Database::connect()->table('solicitud_desvinculacion_tarjeta')
            ->where('id_tarjeta', $idTarjeta)
            ->where('estado', 'PENDIENTE')
            ->countAllResults() > 0;
    }

    private function datosTarjeta(int $idTarjeta): ?array
    {
        return \Config\Database::connect()->table('tarjeta t')
            ->select('t.id_tarjeta, t.id_vehiculo, t.estado, t.saldo_litros, t.saldo_importe, v.tipo_combustible, v.chapa')
            ->join('vehiculo v', 'v.id_vehiculo=t.id_vehiculo', 'left')
            ->where('t.id_tarjeta', $idTarjeta)
            ->get()->getRowArray();
    }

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