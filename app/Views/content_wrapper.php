<?php
/**
 * content_wrapper.php — Dashboard de EASE Combustible
 * Variables que entrega getInicio::inicio():
 *   $totalVehiculos, $totalTarjetasActivas, $totalChoferes, $totalUeb
 *   $movimientosMes, $litrosMes, $importeMes, $litrosDiesel, $litrosGasolina,
 *   $saldoCombustibles (saldo global en litros e importe de tarjetas activas por combustible),
 *   $saldoCombustibles (saldo global en litros e importe de tarjetas activas por combustible),
 *   $porcentajeDiesel, $porcentajeGasolina
 *   $movimientosPendientes, $tarjetasExtraviadas, $vehiculosEstadoMalo, $viajesEnCurso
 *   $ultimosMovimientos, $ultimosViajes, $vehiculosPorEstado,
 *   $consumoPorUeb, $actividadReciente
 *   $precioDiesel, $precioGasolina, $ultimoCierre, $usuario
 */
$nombreCabecera = session('name') . ' ' . (session('apellido') ?? '');
$nombreCabecera = trim($nombreCabecera);
if ($nombreCabecera === '') {
    $nombreCabecera = $usuario ?? 'Usuario';
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-8">
          <h1>
            <i class="fas fa-gas-pump text-primary mr-2"></i>
            Dashboard de Control de Combustible
          </h1>
          <small class="text-muted">EASE Guantánamo — Bienvenido, <?= esc($nombreCabecera) ?></small>
        </div>
        <div class="col-sm-4">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('inicio') ?>">INICIO</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <?php if (in_array((int) session('rol'), [80, 90, 100], true) && ((int) ($movimientosPendientes ?? 0) > 0 || (int) ($viajesPendientes ?? 0) > 0)): ?>
    <div class="container-fluid mb-2">
      <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center mb-0">
        <span>
          <i class="fas fa-exclamation-triangle mr-2"></i>
          <?php if ((int) ($viajesPendientes ?? 0) > 0): ?><?= (int) $viajesPendientes ?> viaje(s) pendiente(s) de autorización. <?php endif ?>
          <?php if ((int) ($movimientosPendientes ?? 0) > 0): ?><?= (int) $movimientosPendientes ?> movimiento(s) pendiente(s) de aprobación.<?php endif ?>
        </span>
        <span class="mt-1 mt-md-0">
          <?php if ((int) ($viajesPendientes ?? 0) > 0): ?><a class="btn btn-warning btn-sm mr-1" href="<?= base_url('viaje_mostrar?estado=pendientes') ?>"><i class="fas fa-route mr-1"></i>Revisar viajes</a><?php endif ?>
          <?php if ((int) ($movimientosPendientes ?? 0) > 0): ?><a class="btn btn-warning btn-sm" href="<?= base_url('movimiento_pendientes') ?>"><i class="fas fa-clipboard-check mr-1"></i>Revisar movimientos</a><?php endif ?>
        </span>
      </div>
    </div>
  <?php endif; ?>

  <?php if ((int) session('rol') === 90 && (int) ($solicitudesDesvinculacionPendientes ?? 0) > 0): ?>
    <div class="container-fluid mb-2">
      <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center mb-0">
        <span><i class="fas fa-unlink mr-2"></i>Hay <?= (int) $solicitudesDesvinculacionPendientes ?> solicitud(es) de desvinculación de tarjeta pendiente(s).</span>
        <a class="btn btn-info btn-sm mt-1 mt-md-0" href="<?= base_url('tarjeta_desvinculacion_pendientes') ?>"><i class="fas fa-clipboard-check mr-1"></i>Revisar solicitudes</a>
      </div>
    </div>
  <?php endif; ?>

  <!-- Main content -->
  <section class="content">

    <!-- ══════════════════════════ FILA 1: KPIs ══════════════════════════ -->
    <div class="row">
      <!-- Vehículos -->
      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3><?= number_format($totalVehiculos ?? 0) ?></h3>
            <p>Vehículos activos</p>
          </div>
          <div class="icon"><i class="fas fa-truck"></i></div>
          <a href="<?= base_url('vehiculo_mostrar') ?>" class="small-box-footer">
            Gestionar <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <!-- Tarjetas activas -->
      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3><?= number_format($totalTarjetasActivas ?? 0) ?></h3>
            <p>Tarjetas activas</p>
          </div>
          <div class="icon"><i class="fas fa-credit-card"></i></div>
          <a href="<?= base_url('tarjeta_mostrar') ?>" class="small-box-footer">
            Gestionar <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <!-- Choferes -->
      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3><?= number_format($totalChoferes ?? 0) ?></h3>
            <p>Choferes registrados</p>
          </div>
          <div class="icon"><i class="fas fa-user-tie"></i></div>
          <a href="<?= base_url('chofer_mostrar') ?>" class="small-box-footer">
            Gestionar <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
      <!-- UEB -->
      <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
          <div class="inner">
            <h3><?= number_format($totalUeb ?? 0) ?></h3>
            <p>UEB activas</p>
          </div>
          <div class="icon"><i class="fas fa-building"></i></div>
          <a href="<?= base_url('ueb_mostrar') ?>" class="small-box-footer">
            Gestionar <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════ SALDO GENERAL DE COMBUSTIBLE ══════════════════════════ -->
    <div class="row">
      <div class="col-12">
        <div class="card card-outline card-success">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-warehouse mr-1"></i>
              Saldo general disponible en la empresa
            </h3>
            <div class="card-tools">
              <span class="badge badge-success">Tarjetas activas</span>
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <!-- Saldo global de Diésel -->
              <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="mb-0">
                      <i class="fas fa-gas-pump text-primary mr-2"></i>Diésel
                    </h4>
                    <span class="badge badge-primary">Diésel</span>
                  </div>
                  <h2 class="text-primary mb-1">
                    <?= number_format($saldoCombustibles['Diesel']['litros'] ?? 0, 2) ?>
                    <small class="text-muted">L</small>
                  </h2>
                  <div class="d-flex justify-content-between flex-wrap">
                    <span class="text-muted">Saldo monetario:</span>
                    <strong><?= number_format($saldoCombustibles['Diesel']['importe'] ?? 0, 2) ?> CUP</strong>
                  </div>
                  <div class="text-muted mt-2">
                    <small>
                      <i class="fas fa-credit-card mr-1"></i>
                      <?= number_format($saldoCombustibles['Diesel']['tarjetas'] ?? 0) ?> tarjeta(s) activa(s)
                    </small>
                  </div>
                </div>
              </div>

              <!-- Saldo global de Gasolina -->
              <div class="col-md-6 mt-3 mt-md-0">
                <div class="border rounded p-3 h-100">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="mb-0">
                      <i class="fas fa-gas-pump text-warning mr-2"></i>Gasolina
                    </h4>
                    <span class="badge badge-warning">Gasolina</span>
                  </div>
                  <h2 class="text-warning mb-1">
                    <?= number_format($saldoCombustibles['Gasolina']['litros'] ?? 0, 2) ?>
                    <small class="text-muted">L</small>
                  </h2>
                  <div class="d-flex justify-content-between flex-wrap">
                    <span class="text-muted">Saldo monetario:</span>
                    <strong><?= number_format($saldoCombustibles['Gasolina']['importe'] ?? 0, 2) ?> CUP</strong>
                  </div>
                  <div class="text-muted mt-2">
                    <small>
                      <i class="fas fa-credit-card mr-1"></i>
                      <?= number_format($saldoCombustibles['Gasolina']['tarjetas'] ?? 0) ?> tarjeta(s) activa(s)
                    </small>
                  </div>
                </div>
              </div>
            </div>
            <small class="text-muted d-block mt-3">
              <i class="fas fa-info-circle mr-1"></i>
              Totales de los saldos registrados en todas las tarjetas activas de la empresa, agrupados por el combustible del vehículo asociado.
            </small>
          </div>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════ FILA 2: Consumo + Alertas ══════════════════════════ -->
    <div class="row">
      <!-- Consumo del mes -->
      <div class="col-md-6">
        <div class="card card-outline card-primary">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-chart-pie mr-1"></i>
              Consumo del mes (<?= date('F Y') ?>)
            </h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-6 text-center border-right">
                <div class="description-block">
                  <h5 class="description-header text-primary" style="font-size:2rem;">
                    <?= number_format($litrosMes ?? 0, 1) ?> <small>L</small>
                  </h5>
                  <span class="description-text">LITROS CONSUMIDOS</span>
                </div>
              </div>
              <div class="col-6 text-center">
                <div class="description-block">
                  <h5 class="description-header text-success" style="font-size:2rem;">
                    $<?= number_format($importeMes ?? 0, 2) ?>
                  </h5>
                  <span class="description-text">IMPORTE</span>
                </div>
              </div>
            </div>

            <hr class="my-3">

            <p class="text-muted mb-1">
              <strong>Desglose por tipo de combustible</strong>
            </p>
            <div class="d-flex justify-content-between mb-1">
              <span><i class="fas fa-circle text-primary mr-1"></i> Diésel</span>
              <span><?= number_format($litrosDiesel ?? 0, 1) ?> L (<?= number_format($porcentajeDiesel ?? 0, 1) ?>%)</span>
            </div>
            <div class="progress progress-sm mb-2">
              <div class="progress-bar bg-primary" style="width: <?= round($porcentajeDiesel ?? 0) ?>%"></div>
            </div>
            <div class="d-flex justify-content-between mb-1">
              <span><i class="fas fa-circle text-warning mr-1"></i> Gasolina</span>
              <span><?= number_format($litrosGasolina ?? 0, 1) ?> L (<?= number_format($porcentajeGasolina ?? 0, 1) ?>%)</span>
            </div>
            <div class="progress progress-sm">
              <div class="progress-bar bg-warning" style="width: <?= round($porcentajeGasolina ?? 0) ?>%"></div>
            </div>

            <div class="text-muted mt-3">
              <small>
                <i class="fas fa-exchange-alt mr-1"></i>
                <?= number_format($movimientosMes ?? 0) ?> movimiento(s) aprobado(s) este mes
              </small>
            </div>
          </div>
        </div>
      </div>

      <!-- Alertas operativas -->
      <div class="col-md-6">
        <div class="card card-outline card-warning">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Alertas Operativas</h3>
          </div>
          <div class="card-body p-0">
            <ul class="list-group list-group-flush">
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>
                  <i class="fas fa-clock text-warning mr-2"></i>
                  Movimientos pendientes de aprobación
                </span>
                <a href="<?= base_url('movimiento_pendientes') ?>">
                  <span class="badge badge-warning badge-pill"><?= number_format($movimientosPendientes ?? 0) ?></span>
                </a>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>
                  <i class="fas fa-credit-card text-danger mr-2"></i>
                  Tarjetas marcadas como EXTRAVIADAS
                </span>
                <a href="<?= base_url('tarjeta_mostrar?estado=EXTRAVIADA') ?>">
                  <span class="badge badge-danger badge-pill"><?= number_format($tarjetasExtraviadas ?? 0) ?></span>
                </a>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>
                  <i class="fas fa-tools text-secondary mr-2"></i>
                  Vehículos en estado técnico MALO
                </span>
                <a href="<?= base_url('vehiculo_mostrar?estado=Malo') ?>">
                  <span class="badge badge-secondary badge-pill"><?= number_format($vehiculosEstadoMalo ?? 0) ?></span>
                </a>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>
                  <i class="fas fa-route text-info mr-2"></i>
                  Viajes en curso (sin cerrar)
                </span>
                <a href="<?= base_url('viaje_mostrar?estado=abiertos') ?>">
                  <span class="badge badge-info badge-pill"><?= number_format($viajesEnCurso ?? 0) ?></span>
                </a>
              </li>
            </ul>
          </div>
          <div class="card-footer text-muted small">
            <i class="fas fa-info-circle mr-1"></i>
            El cierre mensual se bloquea si hay pendientes o viajes abiertos.
          </div>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════ FILA 3: Últimos movimientos + Consumo por UEB ══════════════════════════ -->
    <div class="row">
      <!-- Últimos movimientos -->
      <div class="col-md-7">
        <div class="card card-outline card-secondary">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-gas-pump mr-1"></i> Últimos Movimientos</h3>
            <div class="card-tools">
              <a href="<?= base_url('movimiento_mostrar') ?>" class="btn btn-tool btn-sm">
                Ver todos <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
          <div class="card-body p-0">
            <table id="dashboardMovimientos" class="table table-bordered table-striped table-hover mb-0">
              <thead class="thead-light">
                <tr>
                  <th>Fecha</th>
                  <th>Vehículo</th>
                  <th>Tipo</th>
                  <th class="text-right">Litros</th>
                  <th class="text-right">Importe</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($ultimosMovimientos)) : ?>
                  <?php foreach ($ultimosMovimientos as $m) :
                    $estadoColor = [
                      'PENDIENTE' => 'warning',
                      'APROBADO'  => 'success',
                      'RECHAZADO' => 'danger'
                    ][$m['estado']] ?? 'secondary';
                  ?>
                    <tr>
                      <td><small><?= date('d/m H:i', strtotime($m['fecha_hora'])) ?></small></td>
                      <td>
                        <strong><?= esc($m['chapa']) ?></strong><br>
                        <span class="badge badge-<?= ($m['vehiculo_tipo_combustible'] ?? '') === 'Diesel' ? 'primary' : 'warning' ?>"><?= ($m['vehiculo_tipo_combustible'] ?? '') === 'Diesel' ? 'Diésel' : 'Gasolina' ?></span>
                      </td>
                      <td><small><?= esc($m['tipo']) ?></small></td>
                      <td class="text-right"><?= number_format($m['litros'], 2) ?> L</td>
                      <td class="text-right">$<?= number_format($m['importe'], 2) ?></td>
                      <td><span class="badge badge-<?= $estadoColor ?>"><?= esc($m['estado']) ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else : ?>
                  <tr>
                    <td colspan="6" class="text-center text-muted py-3">
                      <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                      No hay movimientos registrados.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Consumo por UEB -->
      <div class="col-md-5">
        <div class="card card-outline card-primary">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-building mr-1"></i> Consumo por UEB (mes)</h3>
          </div>
          <div class="card-body p-0">
            <?php if (!empty($consumoPorUeb)) : ?>
              <ul class="list-group list-group-flush">
                <?php
                  // Calcular el máximo para dibujar barras proporcionales
                  $maxLitros = 1;
                  foreach ($consumoPorUeb as $u) {
                      $maxLitros = max($maxLitros, (float) $u['litros']);
                  }
                  foreach ($consumoPorUeb as $u) :
                    $porcentaje = ($u['litros'] / $maxLitros) * 100;
                ?>
                  <li class="list-group-item">
                    <div class="d-flex justify-content-between">
                      <strong><?= esc($u['nombre_ueb']) ?></strong>
                      <span><?= number_format($u['litros'], 1) ?> L</span>
                    </div>
                    <div class="progress progress-xs mt-1">
                      <div class="progress-bar bg-primary" style="width: <?= $porcentaje ?>%"></div>
                    </div>
                    <small class="text-muted">$<?= number_format($u['importe'], 2) ?></small>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else : ?>
              <div class="text-center text-muted py-4">
                <i class="fas fa-chart-bar fa-2x mb-2 d-block"></i>
                Sin consumos aprobados este mes.
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════ FILA 4: Últimos viajes + Actividad ══════════════════════════ -->
    <div class="row">
      <!-- Últimos viajes -->
      <div class="col-md-7">
        <div class="card card-outline card-secondary">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-route mr-1"></i> Últimos Viajes</h3>
            <div class="card-tools">
              <a href="<?= base_url('viaje_mostrar') ?>" class="btn btn-tool btn-sm">
                Ver todos <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
          <div class="card-body p-0">
            <table id="dashboardViajes" class="table table-bordered table-striped table-hover mb-0">
              <thead class="thead-light">
                <tr>
                  <th>Salida</th>
                  <th>Vehículo</th>
                  <th>Ruta</th>
                  <th class="text-right">Km</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($ultimosViajes)) : ?>
                  <?php foreach ($ultimosViajes as $v) :
                    $abierto = empty($v['fecha_llegada']);
                    $autorizacion = $v['estado_autorizacion'] ?? 'APROBADO';
                  ?>
                    <tr>
                      <td><small><?= date('d/m H:i', strtotime($v['fecha_salida'])) ?></small></td>
                      <td><strong><?= esc($v['chapa']) ?></strong><br><span class="badge badge-<?= ($v['vehiculo_tipo_combustible'] ?? '') === 'Diesel' ? 'primary' : 'warning' ?>"><?= ($v['vehiculo_tipo_combustible'] ?? '') === 'Diesel' ? 'Diésel' : 'Gasolina' ?></span></td>
                      <td>
                        <small>
                          <?= esc($v['origen']) ?>
                          <i class="fas fa-arrow-right text-muted mx-1"></i>
                          <?= esc($v['destino']) ?>
                        </small>
                      </td>
                      <td class="text-right"><?= number_format($v['kilometros_recorridos'] ?? 0, 1) ?></td>
                      <td>
                        <?php if ($autorizacion === 'PENDIENTE') : ?>
                          <span class="badge badge-warning">Pendiente de autorización</span>
                        <?php elseif ($autorizacion === 'RECHAZADO') : ?>
                          <span class="badge badge-danger">Rechazado</span>
                        <?php elseif ($abierto) : ?>
                          <span class="badge badge-info">En curso</span>
                        <?php else : ?>
                          <span class="badge badge-success">Cerrado</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else : ?>
                  <tr>
                    <td colspan="5" class="text-center text-muted py-3">
                      <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                      No hay viajes registrados.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Actividad reciente (auditoría) -->
      <div class="col-md-5">
        <div class="card card-outline card-info">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-history mr-1"></i> Actividad Reciente</h3>
          </div>
          <div class="card-body p-0" style="max-height:360px; overflow-y:auto;">
            <?php if (!empty($actividadReciente)) : ?>
              <ul class="list-group list-group-flush">
                <?php foreach ($actividadReciente as $a) : ?>
                  <li class="list-group-item">
                    <div class="d-flex">
                      <div class="mr-2 text-primary"><i class="fas fa-user-circle fa-2x"></i></div>
                      <div class="flex-grow-1">
                        <div>
                          <strong><?= esc($a['nombre_usuario'] ?? 'Sistema') ?></strong>
                          <span class="badge badge-light ml-1"><?= esc($a['accion']) ?></span>
                          <small class="text-muted">en <code><?= esc($a['tabla_afectada']) ?></code></small>
                        </div>
                        <small class="text-muted">
                          <i class="far fa-clock mr-1"></i>
                          <?= date('d/m/Y H:i', strtotime($a['fecha_hora'])) ?>
                        </small>
                      </div>
                    </div>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else : ?>
              <div class="text-center text-muted py-4">
                <i class="fas fa-shield-alt fa-2x mb-2 d-block"></i>
                Sin registros de auditoría.
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════ FILA 5: Precios + Último cierre ══════════════════════════ -->
    <div class="row">
      <!-- Precios vigentes -->
      <div class="col-md-6">
        <div class="card card-outline card-success">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-dollar-sign mr-1"></i> Precios Vigentes de Combustible</h3>
          </div>
          <div class="card-body p-0">
            <table id="dashboardPrecios" class="table table-bordered table-striped table-hover mb-0">
              <thead class="thead-light">
                <tr>
                  <th>Tipo</th>
                  <th class="text-right">Precio por litro</th>
                  <th class="text-right">Vigente desde</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><i class="fas fa-circle text-primary mr-1"></i> Diésel</td>
                  <td class="text-right">
                    <?= $precioDiesel ? '$' . number_format((float) $precioDiesel['precio_litro'], 2) : '<span class="text-muted">No registrado</span>' ?>
                  </td>
                  <td class="text-right">
                    <?= $precioDiesel ? date('d/m/Y', strtotime($precioDiesel['fecha_vigencia'])) : '—' ?>
                  </td>
                </tr>
                <tr>
                  <td><i class="fas fa-circle text-warning mr-1"></i> Gasolina</td>
                  <td class="text-right">
                    <?= $precioGasolina ? '$' . number_format((float) $precioGasolina['precio_litro'], 2) : '<span class="text-muted">No registrado</span>' ?>
                  </td>
                  <td class="text-right">
                    <?= $precioGasolina ? date('d/m/Y', strtotime($precioGasolina['fecha_vigencia'])) : '—' ?>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <?php if (in_array((string) session('rol'), ['90', '100'], true)): ?>
            <div class="card-footer">
              <a href="<?= base_url('precio_mostrar') ?>" class="btn btn-sm btn-outline-success">
                <i class="fas fa-plus"></i> Gestionar precios
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Último cierre mensual -->
      <div class="col-md-6">
        <div class="card card-outline card-info">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-calendar-check mr-1"></i> Último Cierre Mensual</h3>
          </div>
          <div class="card-body">
            <?php if (!empty($ultimoCierre)) : ?>
              <dl class="row mb-0">
                <dt class="col-sm-4">UEB</dt>
                <dd class="col-sm-8"><?= esc($ultimoCierre['nombre_ueb']) ?></dd>

                <dt class="col-sm-4">Periodo</dt>
                <dd class="col-sm-8">
                  <?= date('F Y', strtotime($ultimoCierre['periodo'])) ?>
                </dd>

                <dt class="col-sm-4">Fecha de cierre</dt>
                <dd class="col-sm-8">
                  <?= date('d/m/Y H:i', strtotime($ultimoCierre['fecha_cierre'])) ?>
                </dd>

                <dt class="col-sm-4">Estado</dt>
                <dd class="col-sm-8">
                  <span class="badge badge-<?= $ultimoCierre['estado'] === 'CERRADO' ? 'success' : 'warning' ?>">
                    <?= esc($ultimoCierre['estado']) ?>
                  </span>
                </dd>
              </dl>
            <?php else : ?>
              <div class="text-center text-muted py-3">
                <i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>
                Aún no hay cierres mensuales registrados.
              </div>
            <?php endif; ?>
          </div>
          <div class="card-footer">
            <a href="<?= base_url('cierre_mostrar') ?>" class="btn btn-sm btn-outline-info">
              <i class="fas fa-list"></i> Ver todos los cierres
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- ══════════════════════════ FILA 6: Acciones rápidas ══════════════════════════ -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-bolt mr-1"></i> Acciones Rápidas</h3>
          </div>
          <div class="card-body d-flex flex-wrap justify-content-center text-center">
            <?php
              $rolActual = (string) session('rol');
              $acciones = [
                ['icon' => 'gas-pump', 'text' => 'Registrar movimiento', 'url' => 'movimiento_insertar', 'color' => 'primary'],
                ['icon' => 'credit-card', 'text' => 'Nueva tarjeta', 'url' => 'tarjeta_insertar', 'color' => 'success'],
                ['icon' => 'route', 'text' => 'Nuevo viaje', 'url' => 'viaje_insertar', 'color' => 'info'],
                ['icon' => 'file-pdf', 'text' => 'Reporte 0009-08', 'url' => 'reporte_mostrar', 'color' => 'danger'],
              ];
              if (in_array($rolActual, ['90', '100'], true)) {
                  $acciones[] = ['icon' => 'calendar-check', 'text' => 'Cerrar mes', 'url' => 'cierre_nuevo', 'color' => 'warning'];
                  if ((int) ($movimientosPendientes ?? 0) > 0) {
                      $acciones[] = ['icon' => 'clipboard-check', 'text' => 'Aprobar movimientos (' . (int) $movimientosPendientes . ')', 'url' => 'movimiento_pendientes', 'color' => 'warning'];
                  }
              }
              if ($rolActual === '100') {
                  $acciones[] = ['icon' => 'building', 'text' => 'Gestionar UEB', 'url' => 'ueb_mostrar', 'color' => 'secondary'];
                  $acciones[] = ['icon' => 'tags', 'text' => 'Precios', 'url' => 'precio_mostrar', 'color' => 'success'];
                  $acciones[] = ['icon' => 'users-cog', 'text' => 'Usuarios', 'url' => 'usuario_mostrar', 'color' => 'info'];
                  $acciones[] = ['icon' => 'user-shield', 'text' => 'Roles', 'url' => 'rol_mostrar', 'color' => 'dark'];
                  $acciones[] = ['icon' => 'clipboard-list', 'text' => 'Auditoría', 'url' => 'auditoria_mostrar', 'color' => 'secondary'];
              }
              foreach ($acciones as $a) : ?>
              <a href="<?= base_url($a['url']) ?>"
                 class="btn btn-app bg-<?= $a['color'] ?> m-2"
                 style="min-width:130px; min-height:90px;">
                <i class="fas fa-<?= $a['icon'] ?> fa-2x mb-2"></i>
                <span><?= $a['text'] ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
// Envolver en DOMContentLoaded para no depender del orden de carga de jQuery
document.addEventListener('DOMContentLoaded', function () {
  // Animación de conteo en las KPI (opcional, sin jQuery)
  document.querySelectorAll('.small-box .inner h3').forEach(function (el) {
    var target = parseInt(el.textContent.replace(/,/g, '')) || 0;
    if (target === 0) return;
    var actual = 0;
    var step   = Math.max(1, Math.ceil(target / 40));
    var timer  = setInterval(function () {
      actual += step;
      if (actual >= target) { actual = target; clearInterval(timer); }
      el.textContent = actual.toLocaleString();
    }, 25);
  });
});
</script>

<?php if (session('mensaje')) : ?>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (window.Swal) {
        Swal.fire({
          icon: 'success',
          title: '¡Acción realizada!',
          text: <?= json_encode(session('mensaje')) ?>,
          showConfirmButton: false,
          timer: 2500
        });
      }
    });
  </script>
<?php endif; ?>

<?php if (session('error')) : ?>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (window.Swal) {
        Swal.fire({
          icon: 'error',
          title: 'Atención',
          text: <?= json_encode(session('error')) ?>,
          confirmButtonText: 'Entendido'
        });
      }
    });
  </script>
<?php endif; ?>