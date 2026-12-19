<?= $head; ?>
</head>
<?= $body; ?><?= $topmenu; ?><?= $left_menu; ?><?= $control_sidebar; ?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Eliminar vehículo</h1></div></section>
  <section class="content"><div class="container-fluid"><div class="row justify-content-center"><div class="col-md-8">
    <div class="card card-outline card-danger"><div class="card-body text-center">
      <h3>¿Confirma la eliminación definitiva de este vehículo?</h3>
      <div class="alert alert-light border">
        <h4><?= esc($vehiculo['chapa']) ?></h4>
        <p class="mb-0"><?= esc(trim(($vehiculo['marca'] ?? '') . ' ' . ($vehiculo['modelo'] ?? ''))) ?> — <?= esc($vehiculo['nombre_ueb'] ?? '') ?></p>
      </div>
      <?php if ($tarjetasActivas > 0 || $viajesAbiertos > 0): ?>
        <div class="alert alert-warning text-left">
          No es posible eliminarlo porque existen <?= (int) $tarjetasActivas ?> tarjeta(s) vinculada(s) y <?= (int) $viajesAbiertos ?> viaje(s) asociados. Los datos históricos deben conservarse.
        </div>
      <?php else: ?>
        <p class="text-danger">Esta acción es permanente y no podrá deshacerse.</p>
      <?php endif; ?>
      <form method="post" action="<?= site_url('vehiculo_eliminar/' . $id) ?>">
        <?= csrf_field() ?>
        <a href="<?= site_url('vehiculo_mostrar') ?>" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-danger" <?= ($tarjetasActivas > 0 || $viajesAbiertos > 0) ? 'disabled' : '' ?>>Eliminar definitivamente</button>
      </form>
    </div></div>
  </div></div></div></section>
</div>
<?= $footer; ?><?= $fin; ?><?= $scripts; ?>
