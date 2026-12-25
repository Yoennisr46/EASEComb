<?php

namespace App\Controllers;

use App\Models\vehiculoModel;
use App\Models\tarjetaModel;
use App\Models\choferModel;
use App\Models\uebModel;
use App\Models\movimientoCombustibleModel;
use App\Models\viajeModel;
use App\Models\cierreMensualModel;
use App\Models\precioCombustibleModel;
use App\Models\auditoriaModel;

class getInicio extends BaseController
{
    public function inicio()
    {
        // ============================================================
        // MODELOS DEL DOMINIO COMBUSTIBLE
        // ============================================================
        $vehiculoModel  = new vehiculoModel();
        $tarjetaModel   = new tarjetaModel();
        $choferModel    = new choferModel();
        $uebModel       = new uebModel();
        $movModel       = new movimientoCombustibleModel();
        $viajeModel     = new viajeModel();
        $cierreModel    = new cierreMensualModel();
        $precioModel    = new precioCombustibleModel();
        $auditoriaModel = new auditoriaModel();

        $db         = \Config\Database::connect();
        $mesActual  = date('n');
        $annoActual = date('Y');

        // ============================================================
        // 1) MÉTRICAS PRINCIPALES (KPI cards)
        // ============================================================
        $totalVehiculos       = $vehiculoModel->where('activo', 1)->countAllResults();
        $totalTarjetasActivas = $tarjetaModel->where('estado', 'ACTIVA')->countAllResults();
        $totalChoferes        = $choferModel->where('activo', 1)->countAllResults();
        $totalUeb             = $uebModel->where('activo', 1)->countAllResults();

        // ============================================================
        // SALDO GENERAL DISPONIBLE EN LA EMPRESA POR TIPO DE COMBUSTIBLE
        // Solo se suman tarjetas ACTIVAS; el combustible se toma del vehículo vinculado.
        // No se filtra por UEB: representa el saldo global de toda la empresa.
        // ============================================================
        $saldoCombustibles = [
            'Diesel' => ['litros' => 0.0, 'importe' => 0.0, 'tarjetas' => 0],
            'Gasolina' => ['litros' => 0.0, 'importe' => 0.0, 'tarjetas' => 0],
        ];

        $saldoPorTipo = $db->table('tarjeta t')
            ->select('
                v.tipo_combustible,
                COALESCE(SUM(t.saldo_litros), 0) AS litros,
                COALESCE(SUM(t.saldo_importe), 0) AS importe,
                COUNT(t.id_tarjeta) AS tarjetas
            ')
            ->join('vehiculo v', 'v.id_vehiculo = t.id_vehiculo')
            ->where('t.estado', 'ACTIVA')
            ->groupBy('v.tipo_combustible')
            ->get()
            ->getResultArray();

        foreach ($saldoPorTipo as $saldo) {
            $tipo = $saldo['tipo_combustible'] ?? '';
            if (isset($saldoCombustibles[$tipo])) {
                $saldoCombustibles[$tipo] = [
                    'litros' => (float) $saldo['litros'],
                    'importe' => (float) $saldo['importe'],
                    'tarjetas' => (int) $saldo['tarjetas'],
                ];
            }
        }


        // ============================================================
        // 2) CONSUMO DEL MES (solo movimientos APROBADOS)
        // ============================================================
        $consumoMes = $db->table('movimiento_combustible m')
            ->selectSum('m.litros',  'litros')
            ->selectSum('m.importe', 'importe')
            ->selectCount('m.id_movimiento', 'total')
            ->join('tipo_movimiento t', 't.id_tipo_movimiento = m.id_tipo_movimiento')
            ->where('t.nombre', 'Consumo')
            ->where('m.estado', 'APROBADO')
            ->where('MONTH(m.fecha_hora)', $mesActual)
            ->where('YEAR(m.fecha_hora)',  $annoActual)
            ->get()->getRowArray();

        $litrosMes      = (float) ($consumoMes['litros']  ?? 0);
        $importeMes     = (float) ($consumoMes['importe'] ?? 0);
        $movimientosMes = (int)   ($consumoMes['total']   ?? 0);

        // Desglose Diesel vs Gasolina (JOIN tarjeta → vehiculo)
        $consumoPorTipo = $db->table('movimiento_combustible m')
            ->select('m.tipo_combustible, SUM(m.litros) AS litros')->join('tipo_movimiento tm', 'tm.id_tipo_movimiento = m.id_tipo_movimiento')
            ->where('tm.nombre', 'Consumo')
            ->where('m.estado', 'APROBADO')
            ->where('MONTH(m.fecha_hora)', $mesActual)
            ->where('YEAR(m.fecha_hora)',  $annoActual)
            ->groupBy('m.tipo_combustible')
            ->get()->getResultArray();

        $litrosDiesel = 0;
        $litrosGasolina = 0;
        foreach ($consumoPorTipo as $row) {
            if ($row['tipo_combustible'] === 'Diesel')   $litrosDiesel   = (float) $row['litros'];
            if ($row['tipo_combustible'] === 'Gasolina') $litrosGasolina = (float) $row['litros'];
        }
        $porcentajeDiesel   = ($litrosMes > 0) ? ($litrosDiesel   / $litrosMes) * 100 : 0;
        $porcentajeGasolina = ($litrosMes > 0) ? ($litrosGasolina / $litrosMes) * 100 : 0;

        // ============================================================
        // 3) PENDIENTES Y ALERTAS OPERATIVAS
        // ============================================================
        $movimientosPendientes = $movModel->where('estado', 'PENDIENTE')->countAllResults();
        $tarjetasExtraviadas   = $tarjetaModel->where('estado', 'EXTRAVIADA')->countAllResults();
        $vehiculosEstadoMalo   = $vehiculoModel->where('estado_tecnico', 'Malo')->where('activo', 1)->countAllResults();
        $viajesEnCurso         = $viajeModel->where('fecha_llegada', null)->where('estado_autorizacion', 'APROBADO')->countAllResults();
        $viajesPendientes      = $viajeModel->where('estado_autorizacion', 'PENDIENTE')->countAllResults();
        $solicitudesDesvinculacionPendientes = $db->table('solicitud_desvinculacion_tarjeta')->where('estado', 'PENDIENTE')->countAllResults();

        // ============================================================
        // 4) ÚLTIMOS MOVIMIENTOS (5 más recientes)
        // ============================================================
        $ultimosMovimientos = $db->table('movimiento_combustible m')
            ->select('m.id_movimiento, m.fecha_hora, m.litros, m.importe, m.estado,
                      v.chapa, v.tipo_combustible AS vehiculo_tipo_combustible,
                      m.tipo_combustible,
                      c.nombre_completo AS chofer,
                      tm.nombre AS tipo')
            ->join('tarjeta t',          't.id_tarjeta = m.id_tarjeta')
            ->join('vehiculo v',         'v.id_vehiculo = m.id_vehiculo', 'left')
            ->join('tipo_movimiento tm', 'tm.id_tipo_movimiento = m.id_tipo_movimiento')
            ->join('chofer c',           'c.id_chofer = m.id_chofer', 'left')
            ->orderBy('m.fecha_hora', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // ============================================================
        // 5) ÚLTIMOS VIAJES (5 más recientes)
        // ============================================================
        $ultimosViajes = $db->table('viaje vi')
            ->select('vi.id_viaje, vi.fecha_salida, vi.fecha_llegada,
                      vi.origen, vi.destino, vi.kilometros_recorridos, vi.estado_autorizacion,
                      v.chapa, v.tipo_combustible AS vehiculo_tipo_combustible,
                      c.nombre_completo AS chofer')
            ->join('vehiculo v', 'v.id_vehiculo = vi.id_vehiculo')
            ->join('chofer c',   'c.id_chofer   = vi.id_chofer', 'left')
            ->orderBy('vi.fecha_salida', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // ============================================================
        // 6) VEHÍCULOS POR ESTADO TÉCNICO
        // ============================================================
        $vehiculosPorEstado = $db->table('vehiculo')
            ->select('estado_tecnico, COUNT(*) AS total')
            ->where('activo', 1)
            ->groupBy('estado_tecnico')
            ->get()->getResultArray();

        // ============================================================
        // 7) CONSUMO POR UEB (top 5 del mes)
        // ============================================================
        $consumoPorUeb = $db->table('movimiento_combustible m')
            ->select('u.nombre_ueb, SUM(m.litros) AS litros, SUM(m.importe) AS importe')
            ->join('tarjeta t',          't.id_tarjeta = m.id_tarjeta')
            ->join('ueb u',              'u.id_ueb = t.id_ueb')
            ->join('tipo_movimiento tm', 'tm.id_tipo_movimiento = m.id_tipo_movimiento')
            ->where('tm.nombre', 'Consumo')
            ->where('m.estado', 'APROBADO')
            ->where('MONTH(m.fecha_hora)', $mesActual)
            ->where('YEAR(m.fecha_hora)',  $annoActual)
            ->groupBy('u.id_ueb')
            ->orderBy('litros', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // ============================================================
        // 8) ACTIVIDAD RECIENTE (auditoría)
        // ============================================================
        $actividadReciente = $db->table('auditoria a')
            ->select('a.fecha_hora, a.accion, a.tabla_afectada, a.detalles, us.nombre_usuario')
            ->join('usuario us', 'us.id_usuario = a.id_usuario', 'left')
            ->orderBy('a.fecha_hora', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // ============================================================
        // 9) PRECIOS VIGENTES
        // ============================================================
        $precioDiesel = $db->table('precio_combustible')
            ->where('tipo_combustible', 'Diesel')
            ->where('fecha_vigencia <=', date('Y-m-d'))
            ->orderBy('fecha_vigencia', 'DESC')
            ->limit(1)->get()->getRowArray();

        $precioGasolina = $db->table('precio_combustible')
            ->where('tipo_combustible', 'Gasolina')
            ->where('fecha_vigencia <=', date('Y-m-d'))
            ->orderBy('fecha_vigencia', 'DESC')
            ->limit(1)->get()->getRowArray();

        // ============================================================
        // 10) ÚLTIMO CIERRE MENSUAL
        // ============================================================
        $ultimoCierre = $db->table('cierre_mensual c')
            ->select('c.periodo, c.fecha_cierre, c.estado, u.nombre_ueb')
            ->join('ueb u', 'u.id_ueb = c.id_ueb')
            ->orderBy('c.fecha_cierre', 'DESC')
            ->limit(1)->get()->getRowArray();

        // ============================================================
        // DATA PARA LA VISTA
        // ============================================================
        $data = [
            // KPI
            'totalVehiculos'        => $totalVehiculos,
            'totalTarjetasActivas'  => $totalTarjetasActivas,
            'totalChoferes'         => $totalChoferes,
            'totalUeb'              => $totalUeb,
            'saldoCombustibles'     => $saldoCombustibles,
            'movimientosMes'        => $movimientosMes,
            'litrosMes'             => $litrosMes,
            'importeMes'            => $importeMes,
            'litrosDiesel'          => $litrosDiesel,
            'litrosGasolina'        => $litrosGasolina,
            'porcentajeDiesel'      => $porcentajeDiesel,
            'porcentajeGasolina'    => $porcentajeGasolina,
            // Alertas
            'movimientosPendientes' => $movimientosPendientes,
            'tarjetasExtraviadas'   => $tarjetasExtraviadas,
            'vehiculosEstadoMalo'   => $vehiculosEstadoMalo,
            'viajesEnCurso'         => $viajesEnCurso,
            'viajesPendientes'      => $viajesPendientes,
            'solicitudesDesvinculacionPendientes' => $solicitudesDesvinculacionPendientes,
            // Listas
            'ultimosMovimientos'    => $ultimosMovimientos,
            'ultimosViajes'         => $ultimosViajes,
            'vehiculosPorEstado'    => $vehiculosPorEstado,
            'consumoPorUeb'         => $consumoPorUeb,
            'actividadReciente'     => $actividadReciente,
            // Configuración vigente
            'precioDiesel'          => $precioDiesel,
            'precioGasolina'        => $precioGasolina,
            'ultimoCierre'          => $ultimoCierre,
            // Usuario autenticado
            'usuario'               => session('usuario')
                                       ?? session('nombre_usuario')
                                       ?? 'Usuario',
        ];

        // ============================================================
        // COMPOSICIÓN DE VISTAS (mismo patrón del proyecto original)
        // ============================================================
        $headDataTables['head_data_tables'] = view('head_data_tables');
        $datos['head']            = view('1_head', $headDataTables);
        $datos['body']            = view('2_body');
        $datos['topmenu']         = view('3_topmenu');
        $datos['left_menu']       = view('4_left_menu');
        $datos['control_sidebar'] = view('control_sidebar');
        $datos['content_wrapper'] = view('content_wrapper', $data);
        $datos['footer']          = view('footer');
        $datos['fin']             = view('fin');

        $scriptsDataTables['scripts_data_tables'] = view('scripts_data_tables');
        // NOTA: se reemplazó 'persona/scripts_data_tables_function' por un
        // script genérico. Si el dashboard no usa DataTables, esta línea puede omitirse.
        $scriptsDataTables['scripts_data_tables_function'] = view('scripts_data_tables_function');
        $datos['scripts'] = view('scripts', $scriptsDataTables);

        return view('inicio', $datos);
    }
}