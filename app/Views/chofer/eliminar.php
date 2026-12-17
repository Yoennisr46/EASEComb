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
          <h1><i class="fas fa-ban text-danger mr-2"></i>Desactivar Chofer</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">INICIO</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('chofer_mostrar') ?>">Choferes</a></li>
            <li class="breadcrumb-item active">Desactivar</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-6 offset-md-3">
          <div class="card card-outline card-danger">
            <div class="card-body text-center">

              <h3 class="mb-3">¿Está seguro que desea desactivar este chofer?</h3>

              <div class="alert alert-light border">
                <h4 class="mb-1">
                  <i class="fas fa-user-tie mr-2"></i>
                  <strong><?= esc($chofer['nombre_completo']) ?></strong>
                </h4>
                <p class="mb-0 text-muted">
                  Carnet: <?= esc($chofer['carnet_identidad']) ?> <br>
                  UEB: <?= esc($chofer['nombre_ueb'] ?? 'Sin UEB') ?>
                </p>
              </div>

              <?php if ($viajesAbiertos > 0): ?>
                <div class="alert alert-warning text-left">
                  <h6><i class="fas fa-exclamation-triangle mr-1"></i> Dependencias activas:</h6>
                  <ul class="mb-0">
                    <li><strong><?= $viajesAbiertos ?></strong> viaje(s) en curso. Debe cerrarlos primero.</li>
                  </ul>
                </div>
              <?php else: ?>
                <p class="text-muted">
                  <i class="fas fa-info-circle mr-1"></i>
                  El chofer quedará <strong>INACTIVO</strong> pero se conservará para los reportes
                  históricos y la trazabilidad de los viajes (BC-3).
                </p>
              <?php endif; ?>

              <div class="mt-4">
                <?php if ($viajesAbiertos === 0): ?>
                  <a href="<?= site_url('chofer_eliminar/' . $id) ?>"
                     class="btn btn-danger btn-lg">
                    <i class="fas fa-ban mr-1"></i> Sí, desactivar
                  </a>
                <?php else: ?>
                  <button class="btn btn-danger btn-lg" disabled>
                    <i class="fas fa-ban mr-1"></i> No se puede desactivar
                  </button>
                <?php endif; ?>
                <a href="<?= site_url('chofer_mostrar') ?>" class="btn btn-outline-secondary btn-lg ml-2">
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