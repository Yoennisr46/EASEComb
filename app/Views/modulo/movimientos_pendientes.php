<?= $head ?><?= $body ?><?= $topmenu ?><?= $left_menu ?><?= $control_sidebar ?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-8"><h1><i class="fas fa-clipboard-check text-warning mr-2"></i><?= esc($titulo) ?></h1></div>
        <div class="col-sm-4">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('inicio') ?>">INICIO</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('movimiento_mostrar') ?>">Movimientos</a></li>
            <li class="breadcrumb-item active">Pendientes de aprobación</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="alert alert-warning">
        <i class="fas fa-info-circle mr-1"></i>
        Revise los datos antes de decidir. El saldo de las tarjetas solo se modifica cuando el movimiento es aprobado.
      </div>

      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div>
            <span class="font-weight-bold">Movimientos por revisar</span>
            <span class="badge badge-warning ml-2"><?= count($rows) ?></span>
          </div>
          <a href="<?= base_url('movimiento_mostrar') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-list mr-1"></i> Todos los movimientos
          </a>
        </div>

        <div class="card-body table-responsive">
          <table id="example1" class="table table-bordered table-striped table-hover">
            <thead>
              <tr>
                <th>Fecha y hora</th>
                <th>Combustible registrado</th>
                <th>Tarjeta</th>
                <th>Vehículo</th>
                <th>Tipo</th>
                <th>Chofer</th>
                <th>Tarjeta destino</th>
                <th>Litros</th>
                <th>Importe (CUP)</th>
                <th>Kilómetros</th>
                <th>Observaciones</th>
                <th class="no-export">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $fila): ?>
                <tr>
                  <td><?= esc(date('d/m/Y H:i', strtotime($fila['fecha_hora']))) ?></td>
                  <td><span class="badge badge-<?= $fila['tipo_combustible'] === 'Diesel' ? 'primary' : 'warning' ?>"><?= esc($fila['tipo_combustible'] === 'Diesel' ? 'Diésel' : 'Gasolina') ?></span></td>
                  <td><strong><?= esc($fila['numero_tarjeta']) ?></strong></td>
                  <td><strong><?= esc($fila['chapa']) ?></strong><br><span class="badge badge-<?= ($fila['vehiculo_tipo_combustible'] ?? '') === 'Diesel' ? 'primary' : 'warning' ?>"><?= ($fila['vehiculo_tipo_combustible'] ?? '') === 'Diesel' ? 'Diésel' : 'Gasolina' ?></span></td>
                  <td><?= esc($fila['tipo_nombre']) ?></td>
                  <td><?= esc($fila['chofer_nombre'] ?? '—') ?></td>
                  <td><?= esc($fila['tarjeta_destino_numero'] ?? '—') ?></td>
                  <td class="text-right"><?= number_format((float) $fila['litros'], 2) ?></td>
                  <td class="text-right"><?= number_format((float) $fila['importe'], 2) ?></td>
                  <td class="text-right"><?= $fila['kilometros_recorridos'] !== null ? number_format((float) $fila['kilometros_recorridos'], 2) : '—' ?></td>
                  <td><?= esc($fila['observaciones'] ?? '—') ?></td>
                  <td class="text-nowrap no-export">
                    <form class="d-inline" method="post" action="<?= base_url('movimiento_aprobar/'.(int) $fila['id_movimiento']) ?>" onsubmit="return confirm('¿Confirma la aprobación de este movimiento? El saldo de la tarjeta será actualizado.')">
                      <?= csrf_field() ?>
                      <button class="btn btn-success btn-sm mb-1" type="submit">
                        <i class="fas fa-check mr-1"></i>Aprobar
                      </button>
                    </form>
                    <form method="post" action="<?= base_url('movimiento_rechazar/'.(int) $fila['id_movimiento']) ?>" onsubmit="return confirm('¿Confirma el rechazo de este movimiento?')">
                      <?= csrf_field() ?>
                      <input class="form-control form-control-sm mb-1" type="text" name="motivo" maxlength="1000" placeholder="Motivo del rechazo" required>
                      <button class="btn btn-outline-danger btn-sm" type="submit">
                        <i class="fas fa-times mr-1"></i>Rechazar
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach ?>

              <?php if (empty($rows)): ?>
                <tr>
                  <td colspan="12" class="text-center text-muted py-4">
                    <i class="fas fa-check-circle fa-2x d-block mb-2 text-success"></i>
                    No existen movimientos pendientes de aprobación.
                  </td>
                </tr>
              <?php endif ?>
            </tbody>
            <tfoot>
              <tr>
                <th>Fecha y hora</th>
                <th>Combustible registrado</th>
                <th>Tarjeta</th>
                <th>Vehículo</th>
                <th>Tipo</th>
                <th>Chofer</th>
                <th>Tarjeta destino</th>
                <th>Litros</th>
                <th>Importe (CUP)</th>
                <th>Kilómetros</th>
                <th>Observaciones</th>
                <th class="no-export">Acciones</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>
<?= $footer ?><?= $scripts ?><?= $fin ?>
