<?= $head; ?>
</head>
<?= $body; ?>
<?= $topmenu; ?>
<?= $left_menu; ?>
<?= $control_sidebar; ?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1><i class="fas fa-ban text-danger mr-2"></i>Desactivar vehículo</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">INICIO</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('vehiculo_mostrar') ?>">Vehículos</a></li>
            <li class="breadcrumb-item active">Desactivar</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-8 offset-md-2">
          <div class="card card-outline card-danger">
            <div class="card-body text-center">

              <h3 class="mb-3">¿Está seguro que desea desactivar este vehículo?</h3>

              <div class="alert alert-light border">
                <h4 class="mb-1">
                  <i class="fas fa-truck mr-2"></i>
                  <strong><?= esc($vehiculo['chapa']) ?></strong>
                </h4>
                <p class="mb-0 text-muted">
                  <?= esc($vehiculo['marca'] ?? '') ?> <?= esc($vehiculo['modelo'] ?? '') ?>
                  <?= !empty($vehiculo['anno']) ? '(' . esc($vehiculo['anno']) . ')' : '' ?>
                  — <?= esc($vehiculo['nombre_ueb']) ?>
                </p>
              </div>

              <?php if ($tarjetasActivas > 0 || $viajesAbiertos > 0): ?>
                <div class="alert alert-warning text-left">
                  <h6><i class="fas fa-exclamation-triangle mr-1"></i> Este vehículo tiene dependencias activas:</h6>
                  <ul class="mb-0">
                    <?php if ($tarjetasActivas > 0): ?>
                      <li><strong><?= $tarjetasActivas ?></strong> tarjeta(s) ACTIVA(s). Debe desactivarlas primero.</li>
                    <?php endif; ?>
                    <?php if ($viajesAbiertos > 0): ?>
                      <li><strong><?= $viajesAbiertos ?></strong> viaje(s) en curso. Debe cerrarlos primero.</li>
                    <?php endif; ?>
                  </ul>
                </div>
              <?php else: ?>
                <p class="text-muted">
                  <i class="fas fa-info-circle mr-1"></i>
                  El vehículo quedará <strong>INACTIVO</strong> pero se conservará para
                  los reportes históricos (BC-1, BC-3, BC-4 y cierre mensual).
                  Esta acción no elimina datos.
                </p>
              <?php endif; ?>

              <div class="mt-4">
                <?php if ($tarjetasActivas === 0 && $viajesAbiertos === 0): ?>
                  <a href="<?= site_url('vehiculo_eliminar/' . $id) ?>"
                     class="btn btn-danger btn-lg">
                    <i class="fas fa-ban mr-1"></i> Sí, desactivar
                  </a>
                <?php else: ?>
                  <button class="btn btn-danger btn-lg" disabled>
                    <i class="fas fa-ban mr-1"></i> No se puede desactivar
                  </button>
                <?php endif; ?>
                <a href="<?= site_url('vehiculo_mostrar') ?>" class="btn btn-outline-secondary btn-lg ml-2">
                  <i class="fas fa-times mr-1"></i> Cancelar
                </a>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?= $footer; ?>
<?= $fin; ?>
<?= $scripts; ?>