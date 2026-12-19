<?php

namespace App\Models;

use CodeIgniter\Model;

class precioCombustibleModel extends Model
{
    protected $table            = 'precio_combustible';
    protected $primaryKey       = 'id_precio';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;   // El histórico se conserva; la eliminación se bloquea si afecta movimientos registrados
    protected $protectFields    = true;

    protected $allowedFields = [
        'tipo_combustible',
        'precio_litro',
        'fecha_vigencia',
    ];

    protected $useTimestamps = false;

    // ============================================================
    // VALIDACIONES DECLARATIVAS
    // ============================================================
    protected $validationRules = [
        'tipo_combustible' => 'required|in_list[Diesel,Gasolina]',
        'precio_litro'     => 'required|decimal|greater_than[0]',
        'fecha_vigencia'   => 'required|valid_date[Y-m-d]',
    ];

    protected $validationMessages = [
        'precio_litro' => [
            'greater_than' => 'El precio por litro debe ser mayor que cero.',
            'required'     => 'Debe indicar el precio por litro.',
        ],
        'fecha_vigencia' => [
            'required'   => 'Debe indicar la fecha de vigencia del precio.',
            'valid_date' => 'La fecha de vigencia no es válida (formato Y-m-d).',
        ],
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // ============================================================
    // CONSULTA DE PRECIO VIGENTE
    // ============================================================

    /**
     * Devuelve el precio vigente para un tipo de combustible en una fecha dada.
     * Si se omite la fecha, usa HOY.
     *
     * @return float|null El precio por litro, o null si no hay registro.
     */
    public function precioEnFecha(string $tipo, ?string $fecha = null): ?float
    {
        $fecha = $fecha ?? date('Y-m-d');

        $row = $this->where('tipo_combustible', $tipo)
                    ->where('fecha_vigencia <=', $fecha)
                    ->orderBy('fecha_vigencia', 'DESC')
                    ->first();

        return $row ? (float) $row['precio_litro'] : null;
    }

    /**
     * Alias semántico para el método anterior (uso desde otros controladores).
     */
    public function vigentePara(string $tipo, ?string $fecha = null): ?float
    {
        return $this->precioEnFecha($tipo, $fecha);
    }

    /**
     * Precio vigente actual de Diesel y Gasolina al mismo tiempo.
     * Ideal para pintar en la cabecera de los formularios de movimiento.
     *
     * @return array ['Diesel' => float|null, 'Gasolina' => float|null]
     */
    public function getVigentes(): array
    {
        $hoy = date('Y-m-d');
        return [
            'Diesel'   => $this->precioEnFecha('Diesel',   $hoy),
            'Gasolina' => $this->precioEnFecha('Gasolina', $hoy),
        ];
    }

    /**
     * Histórico completo ordenado por tipo y fecha descendente.
     */
    public function getHistorico(?string $tipo = null): array
    {
        $qb = $this->orderBy('tipo_combustible', 'ASC')
                   ->orderBy('fecha_vigencia', 'DESC');
        if ($tipo !== null) {
            $qb->where('tipo_combustible', $tipo);
        }
        return $qb->findAll();
    }

    // ============================================================
    // CÁLCULO CENTRALIZADO DEL IMPORTE
    // ============================================================

    /**
     * Calcula el importe de un movimiento según precio vigente.
     * Si no hay precio registrado, lanza excepción (no inventar valor).
     *
     * @throws \RuntimeException si no existe precio vigente para la fecha.
     */
    public function calcularImporte(float $litros, string $tipo, string $fecha): float
    {
        $precio = $this->precioEnFecha($tipo, $fecha);
        if ($precio === null) {
            throw new \RuntimeException(
                "No hay precio registrado para {$tipo} en la fecha {$fecha}. "
                . 'Registre primero el precio con esa vigencia.'
            );
        }
        return round($litros * $precio, 2);
    }

    // ============================================================
    // CONTROL DE EDICIÓN RETROACTIVA
    // ============================================================

    /**
     * ¿El precio ya fue usado en movimientos APROBADOS? En ese caso
     * editarlo o eliminarlo corrompería el histórico del SIEN.
     */
    public function tieneMovimientosAprobados(int $idPrecio): bool
    {
        $precio = $this->find($idPrecio);
        if (!$precio) return false;

        $db = \Config\Database::connect();
        $desde = $precio['fecha_vigencia'];

        // Siguiente precio del mismo tipo (si existe) marca el fin de esta vigencia
        $siguiente = $this->where('tipo_combustible', $precio['tipo_combustible'])
                          ->where('fecha_vigencia >', $desde)
                          ->orderBy('fecha_vigencia', 'ASC')
                          ->first();
        $hasta = $siguiente ? $siguiente['fecha_vigencia'] : '9999-12-31';

        return $db->table('movimiento_combustible m')
            ->join('tarjeta t',   't.id_tarjeta = m.id_tarjeta')
            ->join('vehiculo v',  'v.id_vehiculo = t.id_vehiculo')
            ->where('v.tipo_combustible', $precio['tipo_combustible'])
            ->where('m.estado', 'APROBADO')
            ->where('m.fecha_hora >=', $desde . ' 00:00:00')
            ->where('m.fecha_hora <',  $hasta . ' 00:00:00')
            ->countAllResults() > 0;
    }
}