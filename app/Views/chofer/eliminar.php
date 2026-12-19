<?= $head; ?>
</head>
<?= $body; ?><?= $topmenu; ?><?= $left_menu; ?><?= $control_sidebar; ?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Eliminar chofer</h1></div></section>
  <section class="content"><div class="container-fluid"><div class="row justify-content-center"><div class="col-md-7">
    <div class="card card-outline card-danger"><div class="card-body text-center">
      <h3>¿Confirma la eliminación definitiva de este chofer?</h3>
      <div class="alert alert-light border">
        <h4><?= esc($chofer['nombre_completo']) ?></h4>
        <p class="mb-0">Carnet: <?= esc($chofer['carnet_identidad']) ?><br>UEB: <?= esc($chofer['nombre_ueb'] ?? 'Sin UEB') ?></p>
      </div>
      <?php if ($viajesAbiertos > 0 || $movimientosAsociados > 0): ?>
        <div class="alert alert-warning text-left">
          No es posible eliminarlo porque existen <?= (int) $viajesAbiertos ?> viaje(s) y <?= (int) $movimientosAsociados ?> movimiento(s) asociados. El historial debe conservarse.
        </div>
      <?php else: ?>
        <p class="text-danger">Esta acción es permanente y no podrá deshacerse.</p>
      <?php endif; ?>
      <form method="post" action="<?= site_url('chofer_eliminar/' . $id) ?>">
        <?= csrf_field() ?>
        <a href="<?= site_url('chofer_mostrar') ?>" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-danger" <?= ($viajesAbiertos > 0 || $movimientosAsociados > 0) ? 'disabled' : '' ?>>Eliminar definitivamente</button>
      </form>
    </div></div>
  </div></div></div></section>
</div>
<?= $footer; ?><?= $fin; ?><?= $scripts; ?>
