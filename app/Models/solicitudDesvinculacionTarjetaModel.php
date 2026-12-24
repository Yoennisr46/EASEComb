<?php

namespace App\Models;

use CodeIgniter\Model;

class solicitudDesvinculacionTarjetaModel extends Model
{
    protected $table = 'solicitud_desvinculacion_tarjeta';
    protected $primaryKey = 'id_solicitud';
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_tarjeta',
        'id_vehiculo',
        'motivo',
        'detalle',
        'estado',
        'id_usuario_solicita',
        'fecha_solicitud',
        'id_usuario_aprueba',
        'fecha_aprobacion',
        'observaciones_aprobacion',
    ];
    protected $useTimestamps = false;

    public function solicitar(int $idTarjeta, int $idUsuario, string $motivo, string $detalle): int
    {
        $motivos = ['VENCIMIENTO', 'EXTRAVIO', 'DECISION_EMPRESA', 'OTRO'];
        if (!in_array($motivo, $motivos, true)) {
            throw new \RuntimeException('Seleccione un motivo válido para la desvinculación.');
        }
        if (trim($detalle) === '') {
            throw new \RuntimeException('Explique brevemente el motivo de la solicitud.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $tarjeta = $db->query(
                'SELECT id_tarjeta, id_vehiculo, estado
                 FROM tarjeta WHERE id_tarjeta = ? FOR UPDATE',
                [$idTarjeta]
            )->getRowArray();

            if (!$tarjeta) throw new \RuntimeException('La tarjeta no existe.');
            if ($tarjeta['id_vehiculo'] === null) throw new \RuntimeException('La tarjeta ya está desvinculada de un vehículo.');

            $pendiente = $db->table($this->table)
                ->where('id_tarjeta', $idTarjeta)
                ->where('estado', 'PENDIENTE')
                ->countAllResults();
            if ($pendiente > 0) throw new \RuntimeException('Esta tarjeta ya tiene una solicitud de desvinculación pendiente.');

            $viajeAbierto = $db->table('viaje')
                ->where('id_vehiculo', (int) $tarjeta['id_vehiculo'])
                ->where('fecha_llegada', null)
                ->where('estado_autorizacion !=', 'RECHAZADO')
                ->countAllResults();
            if ($viajeAbierto > 0) {
                throw new \RuntimeException('No se puede solicitar la desvinculación mientras el vehículo tenga un viaje abierto.');
            }

            $movimientosPendientes = $db->table('movimiento_combustible')
                ->groupStart()
                    ->where('id_tarjeta', $idTarjeta)
                    ->orWhere('id_tarjeta_destino', $idTarjeta)
                ->groupEnd()
                ->where('estado', 'PENDIENTE')
                ->countAllResults();
            if ($movimientosPendientes > 0) {
                throw new \RuntimeException('No se puede solicitar la desvinculación: la tarjeta participa en movimientos pendientes de aprobación.');
            }

            $id = $this->insert([
                'id_tarjeta' => $idTarjeta,
                'id_vehiculo' => (int) $tarjeta['id_vehiculo'],
                'motivo' => $motivo,
                'detalle' => trim($detalle),
                'estado' => 'PENDIENTE',
                'id_usuario_solicita' => $idUsuario,
                'fecha_solicitud' => date('Y-m-d H:i:s'),
            ], true);

            if (!$id || !$db->transStatus()) {
                throw new \RuntimeException('No se pudo registrar la solicitud de desvinculación.');
            }
            $db->transCommit();
            return (int) $id;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    public function aprobar(int $idSolicitud, int $idDirector): bool
    {
        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $solicitud = $db->query(
                'SELECT * FROM solicitud_desvinculacion_tarjeta
                 WHERE id_solicitud = ? FOR UPDATE',
                [$idSolicitud]
            )->getRowArray();

            if (!$solicitud) throw new \RuntimeException('La solicitud no existe.');
            if ($solicitud['estado'] !== 'PENDIENTE') {
                throw new \RuntimeException('Solo se pueden aprobar solicitudes pendientes.');
            }

            $tarjeta = $db->query(
                'SELECT id_tarjeta, id_vehiculo, estado
                 FROM tarjeta WHERE id_tarjeta = ? FOR UPDATE',
                [(int) $solicitud['id_tarjeta']]
            )->getRowArray();

            if (!$tarjeta || $tarjeta['id_vehiculo'] === null
                || (int) $tarjeta['id_vehiculo'] !== (int) $solicitud['id_vehiculo']) {
                throw new \RuntimeException('La asociación de la tarjeta cambió desde que se solicitó. Revise el caso antes de aprobar.');
            }

            $viajeAbierto = $db->table('viaje')
                ->where('id_vehiculo', (int) $solicitud['id_vehiculo'])
                ->where('fecha_llegada', null)
                ->where('estado_autorizacion !=', 'RECHAZADO')
                ->countAllResults();
            if ($viajeAbierto > 0) {
                throw new \RuntimeException('No se puede aprobar: el vehículo todavía tiene un viaje abierto.');
            }

            $movimientosPendientes = $db->table('movimiento_combustible')
                ->groupStart()
                    ->where('id_tarjeta', (int) $solicitud['id_tarjeta'])
                    ->orWhere('id_tarjeta_destino', (int) $solicitud['id_tarjeta'])
                ->groupEnd()
                ->where('estado', 'PENDIENTE')
                ->countAllResults();
            if ($movimientosPendientes > 0) {
                throw new \RuntimeException('No se puede aprobar: la tarjeta todavía participa en movimientos pendientes.');
            }

            $nuevoEstadoTarjeta = $solicitud['motivo'] === 'EXTRAVIO' ? 'EXTRAVIADA' : 'INACTIVA';
            if (!$db->table('tarjeta')->where('id_tarjeta', (int) $solicitud['id_tarjeta'])->update([
                'id_vehiculo' => null,
                'estado' => $nuevoEstadoTarjeta,
            ])) {
                throw new \RuntimeException('No se pudo desvincular la tarjeta del vehículo.');
            }

            $ok = $this->update($idSolicitud, [
                'estado' => 'APROBADA',
                'id_usuario_aprueba' => $idDirector,
                'fecha_aprobacion' => date('Y-m-d H:i:s'),
            ]);
            if (!$ok || !$db->transStatus()) {
                throw new \RuntimeException('No se pudo completar la aprobación de la solicitud.');
            }

            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    public function rechazar(int $idSolicitud, int $idDirector, string $motivo): bool
    {
        if (trim($motivo) === '') {
            throw new \RuntimeException('Debe indicar el motivo del rechazo.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $solicitud = $db->query(
                'SELECT id_solicitud, estado FROM solicitud_desvinculacion_tarjeta WHERE id_solicitud = ? FOR UPDATE',
                [$idSolicitud]
            )->getRowArray();

            if (!$solicitud) throw new \RuntimeException('La solicitud no existe.');
            if ($solicitud['estado'] !== 'PENDIENTE') {
                throw new \RuntimeException('Solo se pueden rechazar solicitudes pendientes.');
            }

            $ok = $this->update($idSolicitud, [
                'estado' => 'RECHAZADA',
                'id_usuario_aprueba' => $idDirector,
                'fecha_aprobacion' => date('Y-m-d H:i:s'),
                'observaciones_aprobacion' => trim($motivo),
            ]);
            if (!$ok || !$db->transStatus()) {
                throw new \RuntimeException('No se pudo registrar el rechazo de la solicitud.');
            }

            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }


    public function getPendientes(): array
    {
        return $this->select('
                solicitud_desvinculacion_tarjeta.*,
                t.numero_tarjeta,
                v.chapa,
                u.nombre_usuario AS solicitado_por
            ')
            ->join('tarjeta t', 't.id_tarjeta = solicitud_desvinculacion_tarjeta.id_tarjeta')
            ->join('vehiculo v', 'v.id_vehiculo = solicitud_desvinculacion_tarjeta.id_vehiculo')
            ->join('usuario u', 'u.id_usuario = solicitud_desvinculacion_tarjeta.id_usuario_solicita')
            ->where('solicitud_desvinculacion_tarjeta.estado', 'PENDIENTE')
            ->orderBy('solicitud_desvinculacion_tarjeta.fecha_solicitud', 'ASC')
            ->findAll();
    }
}
