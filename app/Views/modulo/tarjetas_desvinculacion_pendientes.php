<?= $head ?><?= $body ?><?= $topmenu ?><?= $left_menu ?><?= $control_sidebar ?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1><?= esc($titulo) ?></h1></div></section>
  <section class="content"><div class="container-fluid">
    <?php if (session()->getFlashdata('mensaje')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('mensaje')) ?></div><?php endif ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
    <div class="alert alert-warning">La aprobación desvincula la tarjeta, conserva su saldo e historial y cambia su estado a INACTIVA. Si el motivo es extravío, pasa a EXTRAVIADA. Solo el Director puede aprobar o rechazar.</div>
    <div class="card"><div class="card-header"><strong>Solicitudes pendientes</strong> <span class="badge badge-warning ml-1"><?= count($rows) ?></span></div>
      <div class="card-body table-responsive">
        <table id="example1" class="table table-bordered table-striped">
          <thead><tr><th>Fecha</th><th>Tarjeta</th><th>Vehículo</th><th>Motivo</th><th>Justificación</th><th>Solicitado por</th><th>Acciones</th></tr></thead>
          <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= esc(date('d/m/Y H:i', strtotime($row['fecha_solicitud']))) ?></td>
              <td><?= esc($row['numero_tarjeta']) ?></td>
              <td><?= esc($row['chapa']) ?></td>
              <td><?= esc(['VENCIMIENTO'=>'Vencimiento','EXTRAVIO'=>'Extravío','DECISION_EMPRESA'=>'Decisión de la empresa','OTRO'=>'Otro'][$row['motivo']] ?? $row['motivo']) ?></td>
              <td><?= esc($row['detalle']) ?></td>
              <td><?= esc($row['solicitado_por']) ?></td>
              <td class="text-nowrap">
                <form class="d-inline" method="post" action="<?= base_url('tarjeta_desvinculacion_aprobar/'.(int)$row['id_solicitud']) ?>" onsubmit="return confirm('¿Aprobar la desvinculación de esta tarjeta?')">
                  <?= csrf_field() ?><button class="btn btn-success btn-sm mb-1" type="submit"><i class="fas fa-check mr-1"></i>Aprobar</button>
                </form>
                <form method="post" action="<?= base_url('tarjeta_desvinculacion_rechazar/'.(int)$row['id_solicitud']) ?>" onsubmit="return confirm('¿Rechazar esta solicitud?')">
                  <?= csrf_field() ?><input class="form-control form-control-sm mb-1" name="motivo" maxlength="1000" placeholder="Motivo del rechazo" required>
                  <button class="btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-times mr-1"></i>Rechazar</button>
                </form>
              </td>
            </tr>
          <?php endforeach ?>
          <?php if (empty($rows)): ?><tr><td colspan="7" class="text-center text-muted py-4">No hay solicitudes pendientes.</td></tr><?php endif ?>
          </tbody>
        </table>
      </div>
    </div>
    <a href="<?= base_url('tarjeta_mostrar') ?>" class="btn btn-secondary">Volver a tarjetas</a>
  </div></section>
</div>
<?= $footer ?><?= $scripts ?><?= $fin ?>
