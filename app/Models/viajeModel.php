<?php

namespace App\Models;

use CodeIgniter\Model;

class viajeModel extends Model
{
    protected $table            = 'viaje';
    protected $primaryKey       = 'id_viaje';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'id_vehiculo',
        'id_chofer',
        'id_ueb',
        'fecha_salida',
        'fecha_llegada',
        'origen',
        'destino',
        'municipio_origen',
        'municipio_destino',
        'carga_transportada_t',
        'kilometros_recorridos',
        'observaciones',
    
        'id_usuario_registra',
        'estado_autorizacion',
        'id_usuario_autoriza',
        'fecha_autorizacion',
        'motivo_rechazo',];

    protected $useTimestamps = false;

    // ============================================================
    // VALIDACIONES DECLARATIVAS
    // ============================================================
    protected $validationRules = [
        'id_vehiculo'          => 'required|integer|is_not_unique[vehiculo.id_vehiculo]',
        'id_chofer'            => 'permit_empty|integer|is_not_unique[chofer.id_chofer]',
        'id_ueb'               => 'required|integer|is_not_unique[ueb.id_ueb]',
        'fecha_salida'         => 'required|valid_date[Y-m-d H:i:s]',
        'fecha_llegada'        => 'permit_empty|valid_date[Y-m-d H:i:s]',
        'origen'               => 'required|max_length[150]',
        'destino'              => 'required|max_length[150]',
        'municipio_origen'     => 'permit_empty|max_length[100]',
        'municipio_destino'    => 'permit_empty|max_length[100]',
        'carga_transportada_t' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'kilometros_recorridos'=> 'permit_empty|decimal|greater_than_equal_to[0]',
        'observaciones'        => 'permit_empty|max_length[1000]',
    ];

    protected $validationMessages = [
        'fecha_salida' => [
            'required'   => 'La fecha de salida es obligatoria.',
            'valid_date' => 'Debe indicar una fecha de salida válida.',
        ],
        'origen'  => ['required' => 'El origen es obligatorio.'],
        'destino' => ['required' => 'El destino es obligatorio.'],
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // ============================================================
    // REGISTRO CON VALIDACIONES DE NEGOCIO
    // ============================================================

    /**
     * Registra un viaje abierto y valida las relaciones operativas.
     * Un vehículo y un chofer no pueden tener dos viajes abiertos simultáneamente.
     */
    public function registrar(array $datos): int
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $idVehiculo = (int) ($datos['id_vehiculo'] ?? 0);
            $idUeb = (int) ($datos['id_ueb'] ?? 0);
            $idChofer = !empty($datos['id_chofer']) ? (int) $datos['id_chofer'] : null;

            // Bloquea el vehículo para evitar que dos peticiones creen viajes abiertos simultáneos.
            $vehiculo = $db->query(
                'SELECT id_vehiculo, id_ueb, activo
                 FROM vehiculo
                 WHERE id_vehiculo = ?
                 FOR UPDATE',
                [$idVehiculo]
            )->getRowArray();

            if (!$vehiculo) {
                throw new \RuntimeException('El vehículo seleccionado no existe.');
            }
            if ((int) $vehiculo['activo'] !== 1) {
                throw new \RuntimeException('No se puede registrar un viaje para un vehículo inactivo.');
            }
            if ((int) $vehiculo['id_ueb'] !== $idUeb) {
                throw new \RuntimeException('La UEB seleccionada no coincide con la UEB asignada al vehículo.');
            }

            $tarjetaActiva = $db->query(
                "SELECT id_tarjeta FROM tarjeta
                 WHERE id_vehiculo = ? AND estado = 'ACTIVA'
                 LIMIT 1 FOR UPDATE",
                [$idVehiculo]
            )->getRowArray();
            if (!$tarjetaActiva) {
                throw new \RuntimeException('El vehículo debe tener una tarjeta activa vinculada para registrar un viaje.');
            }

            $solicitudDesvinculacion = $db->table('solicitud_desvinculacion_tarjeta')
                ->where('id_tarjeta', (int) $tarjetaActiva['id_tarjeta'])
                ->where('estado', 'PENDIENTE')
                ->countAllResults();
            if ($solicitudDesvinculacion > 0) {
                throw new \RuntimeException('La tarjeta activa tiene una solicitud de desvinculación pendiente. El Director debe decidir antes de iniciar otro viaje.');
            }

            $viajeVehiculoAbierto = $db->query(
                'SELECT id_viaje
                 FROM viaje
                 WHERE id_vehiculo = ? AND fecha_llegada IS NULL AND estado_autorizacion <> \'RECHAZADO\'
                 LIMIT 1
                 FOR UPDATE',
                [$idVehiculo]
            )->getRowArray();

            if ($viajeVehiculoAbierto) {
                throw new \RuntimeException('El vehículo ya tiene un viaje abierto. Debe cerrarlo antes de registrar otro.');
            }

            if ($idChofer !== null) {
                $chofer = $db->query(
                    'SELECT id_chofer, id_ueb, activo
                     FROM chofer
                     WHERE id_chofer = ?
                     FOR UPDATE',
                    [$idChofer]
                )->getRowArray();

                if (!$chofer) {
                    throw new \RuntimeException('El chofer seleccionado no existe.');
                }
                if ((int) $chofer['activo'] !== 1) {
                    throw new \RuntimeException('No se puede asignar un chofer inactivo a un viaje.');
                }
                if ((int) $chofer['id_ueb'] !== $idUeb) {
                    throw new \RuntimeException('La UEB del chofer no coincide con la UEB del viaje.');
                }

                $viajeChoferAbierto = $db->query(
                    'SELECT id_viaje
                     FROM viaje
                     WHERE id_chofer = ? AND fecha_llegada IS NULL AND estado_autorizacion <> \'RECHAZADO\'
                     LIMIT 1
                     FOR UPDATE',
                    [$idChofer]
                )->getRowArray();

                if ($viajeChoferAbierto) {
                    throw new \RuntimeException('El chofer ya tiene otro viaje abierto. Debe cerrarlo antes de asignarlo nuevamente.');
                }
            }

            $datos['estado_autorizacion'] = 'PENDIENTE';
            $idViaje = $this->insert($datos, true);
            if ($idViaje === false || $idViaje === null || (int) $idViaje <= 0) {
                $errores = $this->errors();
                $mensaje = $errores
                    ? implode(' ', array_values($errores))
                    : 'No se pudo registrar el viaje. Verifique los datos introducidos.';
                throw new \RuntimeException($mensaje);
            }

            if (!$db->transStatus()) {
                throw new \RuntimeException('No se pudo confirmar el registro del viaje.');
            }

            $db->transCommit();
            return (int) $idViaje;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    /**
     * Aprueba un viaje. El controlador limita esta acción a los autorizadores operativos.
     */
    public function aprobar(int $idViaje, int $idUsuario): bool
    {
        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $viaje = $db->query(
                'SELECT id_viaje, estado_autorizacion FROM viaje WHERE id_viaje = ? FOR UPDATE',
                [$idViaje]
            )->getRowArray();

            if (!$viaje) throw new \RuntimeException('El viaje no existe.');
            if ($viaje['estado_autorizacion'] !== 'PENDIENTE') {
                throw new \RuntimeException('Solo se pueden aprobar viajes pendientes de autorización.');
            }

            $ok = $this->update($idViaje, [
                'estado_autorizacion' => 'APROBADO',
                'id_usuario_autoriza' => $idUsuario,
                'fecha_autorizacion' => date('Y-m-d H:i:s'),
                'motivo_rechazo' => null,
            ]);
            if (!$ok || !$db->transStatus()) throw new \RuntimeException('No se pudo aprobar el viaje.');

            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }


    /**
     * Rechaza un viaje pendiente y conserva la justificación para auditoría.
     */
    public function rechazar(int $idViaje, int $idUsuario, string $motivo): bool
    {
        if (trim($motivo) === '') throw new \RuntimeException('Debe indicar el motivo del rechazo.');

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $viaje = $db->query(
                'SELECT id_viaje, estado_autorizacion FROM viaje WHERE id_viaje = ? FOR UPDATE',
                [$idViaje]
            )->getRowArray();

            if (!$viaje) throw new \RuntimeException('El viaje no existe.');
            if ($viaje['estado_autorizacion'] !== 'PENDIENTE') {
                throw new \RuntimeException('Solo se pueden rechazar viajes pendientes de autorización.');
            }

            $ok = $this->update($idViaje, [
                'estado_autorizacion' => 'RECHAZADO',
                'id_usuario_autoriza' => $idUsuario,
                'fecha_autorizacion' => date('Y-m-d H:i:s'),
                'motivo_rechazo' => trim($motivo),
            ]);
            if (!$ok || !$db->transStatus()) throw new \RuntimeException('No se pudo rechazar el viaje.');

            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }


    /**
     * Cierra un viaje y registra/descuenta su consumo normado en una transacción.
     * L/100km se calcula con kilómetros; L/h con las horas transcurridas.
     */
    public function cerrar(int $idViaje, array $datosCierre, int $idUsuario): array
    {
        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $viaje = $db->query(
                'SELECT vi.*, v.chapa, v.tipo_combustible, v.norma_consumo, v.unidad_norma
                 FROM viaje vi INNER JOIN vehiculo v ON v.id_vehiculo = vi.id_vehiculo
                 WHERE vi.id_viaje = ? FOR UPDATE',
                [$idViaje]
            )->getRowArray();

            if (!$viaje) throw new \RuntimeException('El viaje no existe.');
            if (($viaje['estado_autorizacion'] ?? '') !== 'APROBADO') throw new \RuntimeException('El viaje debe estar autorizado antes de cerrarse.');
            if (!empty($viaje['fecha_llegada'])) throw new \RuntimeException('El viaje ya está cerrado.');

            $fechaLlegada = trim((string) ($datosCierre['fecha_llegada'] ?? ''));
            $salidaTs = strtotime($viaje['fecha_salida']);
            $llegadaTs = strtotime($fechaLlegada);
            if ($llegadaTs === false || $salidaTs === false) throw new \RuntimeException('La fecha de llegada no es válida.');
            if ($llegadaTs < $salidaTs) throw new \RuntimeException('La fecha de llegada no puede ser anterior a la salida.');

            $kilometros = (float) ($datosCierre['kilometros_recorridos'] ?? 0);
            $carga = (float) ($datosCierre['carga_transportada_t'] ?? 0);
            if ($kilometros <= 0) throw new \RuntimeException('Los kilómetros recorridos deben ser mayores que cero.');
            if ($carga < 0) throw new \RuntimeException('La carga transportada no puede ser negativa.');

            $norma = (float) ($viaje['norma_consumo'] ?? 0);
            $unidad = (string) ($viaje['unidad_norma'] ?? 'L/100km');
            if ($norma <= 0) throw new \RuntimeException('El vehículo no tiene una norma de consumo válida.');
            $horas = ($llegadaTs - $salidaTs) / 3600;

            if ($unidad === 'L/100km') $litros = round(($kilometros * $norma) / 100, 2);
            elseif ($unidad === 'L/h') $litros = round($horas * $norma, 2);
            else throw new \RuntimeException('La unidad de la norma de consumo del vehículo no es válida.');
            if ($litros <= 0) throw new \RuntimeException('El consumo calculado es cero. Revise la norma y las fechas del viaje.');

            $tarjeta = $db->query(
                "SELECT id_tarjeta, estado, saldo_litros, saldo_importe FROM tarjeta
                 WHERE id_vehiculo = ? AND estado = 'ACTIVA' LIMIT 1 FOR UPDATE",
                [(int) $viaje['id_vehiculo']]
            )->getRowArray();
            if (!$tarjeta) throw new \RuntimeException('El vehículo no tiene una tarjeta activa. No se puede cerrar el viaje.');
            $solicitudDesvinculacion = $db->table('solicitud_desvinculacion_tarjeta')
                ->where('id_tarjeta', (int) $tarjeta['id_tarjeta'])
                ->where('estado', 'PENDIENTE')
                ->countAllResults();
            if ($solicitudDesvinculacion > 0) {
                throw new \RuntimeException('No se puede cerrar el viaje: la tarjeta activa tiene una solicitud de desvinculación pendiente.');
            }
            // El saldo se descuenta solo al aprobar el movimiento de consumo generado al cerrar.

            $fechaMovimiento = date('Y-m-d H:i:s', $llegadaTs);
            $importe = (new precioCombustibleModel())->calcularImporte($litros, (string) $viaje['tipo_combustible'], substr($fechaMovimiento, 0, 10));
            $tipoConsumo = $db->table('tipo_movimiento')->select('id_tipo_movimiento')->where('nombre', 'Consumo')->get()->getRow('id_tipo_movimiento');
            if (!$tipoConsumo) throw new \RuntimeException('No está configurado el tipo de movimiento Consumo.');

            // No se modifica el saldo aquí: el consumo queda PENDIENTE de aprobación.

            $observacionesViaje = trim((string) ($viaje['observaciones'] ?? ''));
            $observacionesCierre = trim((string) ($datosCierre['observaciones'] ?? ''));
            if ($observacionesCierre !== '') $observacionesViaje = trim($observacionesViaje . "\nCierre: " . $observacionesCierre);

            $okViaje = $db->table('viaje')->where('id_viaje', $idViaje)->where('fecha_llegada', null)->update([
                'fecha_llegada' => $fechaMovimiento,
                'kilometros_recorridos' => $kilometros,
                'carga_transportada_t' => $carga,
                'observaciones' => $observacionesViaje,
            ]);
            if (!$okViaje) throw new \RuntimeException('No se pudo actualizar el cierre del viaje.');

            $okMovimiento = $db->table('movimiento_combustible')->insert([
                'fecha_hora' => $fechaMovimiento,
                'id_tarjeta' => (int) $tarjeta['id_tarjeta'],
                'id_vehiculo' => (int) $viaje['id_vehiculo'],
                'id_tipo_movimiento' => (int) $tipoConsumo,
                'tipo_combustible' => $viaje['tipo_combustible'],
                'id_chofer' => $viaje['id_chofer'] ?: null,
                'id_viaje' => $idViaje,
                'litros' => $litros,
                'importe' => $importe,
                'kilometros_recorridos' => $kilometros,
                'numero_viajes' => 1,
                'carga_transportada_t' => $carga,
                'estado' => 'PENDIENTE',
                'id_usuario_registra' => $idUsuario,
                'observaciones' => 'Consumo automático por cierre del viaje #' . $idViaje . '. Norma aplicada: ' . number_format($norma, 2) . ' ' . $unidad . '.',
            ]);
            if (!$okMovimiento) throw new \RuntimeException('No se pudo registrar el movimiento automático de consumo.');
            $idMovimiento = (int) $db->insertID();
            if (!$db->transStatus()) throw new \RuntimeException('No se pudo confirmar la transacción del cierre de viaje.');

            $db->transCommit();
            return [
                'id_movimiento' => $idMovimiento,
                'litros' => $litros,
                'importe' => $importe,
                'saldo_litros' => (float) $tarjeta['saldo_litros'],
                'tipo_combustible' => (string) $viaje['tipo_combustible'],
                'chapa' => (string) $viaje['chapa'],
                'unidad_norma' => $unidad,
                'norma_consumo' => $norma,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    // ============================================================
    // HELPERS DE ESTADO OPERATIVO
    // ============================================================

    public function vehiculoTieneViajeAbierto(int $idVehiculo): bool
    {
        return $this->where('id_vehiculo', $idVehiculo)
                    ->where('fecha_llegada', null)
                    ->where('estado_autorizacion !=', 'RECHAZADO')
                    ->countAllResults() > 0;
    }

    public function choferTieneViajeAbierto(int $idChofer): bool
    {
        return $this->where('id_chofer', $idChofer)
                    ->where('fecha_llegada', null)
                    ->where('estado_autorizacion !=', 'RECHAZADO')
                    ->countAllResults() > 0;
    }

    /**
     * Viajes abiertos (sin fecha de llegada) — alimenta alertas del dashboard.
     */
    public function getViajesEnCurso(): array
    {
        return $this->select('
                viaje.*,
                v.chapa,
                c.nombre_completo AS chofer_nombre,
                u.nombre_ueb
            ')
            ->join('vehiculo v', 'v.id_vehiculo = viaje.id_vehiculo')
            ->join('chofer c',   'c.id_chofer   = viaje.id_chofer', 'left')
            ->join('ueb u',      'u.id_ueb      = viaje.id_ueb')
            ->where('viaje.fecha_llegada', null)
            ->where('viaje.estado_autorizacion', 'APROBADO')
            ->orderBy('viaje.fecha_salida', 'ASC')
            ->findAll();
    }

    /**
     * Todos los viajes de un vehículo (abiertos y cerrados) para historial.
     */
    public function getDeVehiculo(int $idVehiculo, ?string $desde = null, ?string $hasta = null): array
    {
        $qb = $this->where('id_vehiculo', $idVehiculo);
        if ($desde) $qb->where('fecha_salida >=', $desde . ' 00:00:00');
        if ($hasta) $qb->where('fecha_salida <=', $hasta . ' 23:59:59');
        return $qb->orderBy('fecha_salida', 'DESC')->findAll();
    }

    // ============================================================
    // REPORTES SIEN: MODELOS BC-3 Y BC-4
    // ============================================================

    /**
     * Modelo BC-3: resumen del plan de operaciones por vehículo en un periodo.
     * Devuelve por vehículo: cantidad de viajes, km totales, carga transportada.
     */
    public function getParaBC3(int $mes, int $anio, ?int $idUeb = null): array
    {
        $db = \Config\Database::connect();

        $qb = $db->table('viaje vi')
            ->select('
                v.chapa,
                v.tipo_vehiculo,
                v.tipo_combustible,
                v.marca,
                v.modelo,
                u.nombre_ueb,
                COUNT(vi.id_viaje)                    AS total_viajes,
                COALESCE(SUM(vi.kilometros_recorridos), 0) AS km_totales,
                COALESCE(SUM(vi.carga_transportada_t), 0)  AS carga_total_t
            ')
            ->join('vehiculo v', 'v.id_vehiculo = vi.id_vehiculo')
            ->join('ueb u',      'u.id_ueb = vi.id_ueb')
            ->where('MONTH(vi.fecha_salida)', $mes)
            ->where('YEAR(vi.fecha_salida)',  $anio)
            ->where('vi.fecha_llegada IS NOT NULL', null, false)
            ->where('vi.estado_autorizacion', 'APROBADO')
            ->groupBy(['v.id_vehiculo', 'v.chapa', 'v.tipo_vehiculo', 'v.tipo_combustible', 'v.marca', 'v.modelo', 'u.nombre_ueb'])
            ->orderBy('v.chapa', 'ASC');

        if ($idUeb !== null) {
            $qb->where('vi.id_ueb', $idUeb);
        }

        return $qb->get()->getResultArray();
    }

    /**
     * Modelo BC-4: demanda de transportación de cargas por municipio destino.
     * Agrupa los viajes cerrados del periodo por municipio de destino.
     */
    public function getParaBC4(int $mes, int $anio, ?int $idUeb = null): array
    {
        $db = \Config\Database::connect();

        $qb = $db->table('viaje vi')
            ->select('
                COALESCE(vi.municipio_destino, vi.destino) AS municipio,
                COUNT(vi.id_viaje)                          AS total_viajes,
                COALESCE(SUM(vi.carga_transportada_t), 0)   AS carga_total_t,
                COALESCE(SUM(vi.kilometros_recorridos), 0)  AS km_totales
            ')
            ->where('MONTH(vi.fecha_salida)', $mes)
            ->where('YEAR(vi.fecha_salida)',  $anio)
            ->where('vi.fecha_llegada IS NOT NULL', null, false)
            ->where('vi.estado_autorizacion', 'APROBADO')
            ->groupBy('municipio')
            ->orderBy('carga_total_t', 'DESC');

        if ($idUeb !== null) {
            $qb->where('vi.id_ueb', $idUeb);
        }

        return $qb->get()->getResultArray();
    }
}