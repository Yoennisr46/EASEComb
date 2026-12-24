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
    ];

    protected $useTimestamps = false;

    // ============================================================
    // VALIDACIONES DECLARATIVAS
    // ============================================================
    protected $validationRules = [
        'id_vehiculo'          => 'required|integer|is_not_unique[vehiculo.id_vehiculo]',
        'id_chofer'            => 'permit_empty|integer|is_not_unique[chofer.id_chofer]',
        'id_ueb'               => 'required|integer|is_not_unique[ueb.id_ueb]',
        'fecha_salida'         => 'required|valid_date',
        'fecha_llegada'        => 'permit_empty|valid_date',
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
     * Registra un viaje abierto (fecha_llegada = NULL).
     * Bloquea si el vehículo o el chofer ya tienen un viaje abierto.
     *
     * @return int|false ID del viaje insertado.
     * @throws \RuntimeException si hay conflicto operativo.
     */
    public function registrar(array $datos)
    {
        // Regla 1: el vehículo no puede estar en dos viajes simultáneos
        if ($this->vehiculoTieneViajeAbierto((int) $datos['id_vehiculo'])) {
            throw new \RuntimeException(
                'El vehículo seleccionado ya tiene un viaje abierto. Debe cerrarlo antes de asignar uno nuevo.'
            );
        }

        // Regla 2: el chofer no puede estar en dos viajes simultáneos
        if (!empty($datos['id_chofer'])
            && $this->choferTieneViajeAbierto((int) $datos['id_chofer'])) {
            throw new \RuntimeException(
                'El chofer seleccionado ya está asignado a otro viaje abierto.'
            );
        }

        // Regla 3: el viaje nace ABIERTO
        $datos['fecha_llegada'] = null;

        return $this->insert($datos);
    }

    /**
     * Cierra un viaje: registra llegada, kilómetros y carga definitiva.
     *
     * @throws \RuntimeException si el viaje no existe o ya está cerrado.
     */
    public function cerrar(int $idViaje, array $datosCierre): bool
    {
        $viaje = $this->find($idViaje);
        if (!$viaje) {
            throw new \RuntimeException('El viaje no existe.');
        }
        if (!empty($viaje['fecha_llegada'])) {
            throw new \RuntimeException('El viaje ya está cerrado.');
        }

        $fechaLlegada = $datosCierre['fecha_llegada'] ?? date('Y-m-d H:i:s');

        // Regla temporal: la llegada no puede ser anterior a la salida
        if (strtotime($fechaLlegada) < strtotime($viaje['fecha_salida'])) {
            throw new \RuntimeException(
                'La fecha de llegada no puede ser anterior a la fecha de salida.'
            );
        }

        return $this->update($idViaje, [
            'fecha_llegada'         => $fechaLlegada,
            'kilometros_recorridos' => (float) ($datosCierre['kilometros_recorridos'] ?? $viaje['kilometros_recorridos']),
            'carga_transportada_t'  => (float) ($datosCierre['carga_transportada_t']  ?? $viaje['carga_transportada_t']),
            'observaciones'         => $datosCierre['observaciones'] ?? $viaje['observaciones'],
        ]);
    }

    // ============================================================
    // HELPERS DE ESTADO OPERATIVO
    // ============================================================

    public function vehiculoTieneViajeAbierto(int $idVehiculo): bool
    {
        return $this->where('id_vehiculo', $idVehiculo)
                    ->where('fecha_llegada', null)
                    ->countAllResults() > 0;
    }

    public function choferTieneViajeAbierto(int $idChofer): bool
    {
        return $this->where('id_chofer', $idChofer)
                    ->where('fecha_llegada', null)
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
            ->groupBy('municipio')
            ->orderBy('carga_total_t', 'DESC');

        if ($idUeb !== null) {
            $qb->where('vi.id_ueb', $idUeb);
        }

        return $qb->get()->getResultArray();
    }
}