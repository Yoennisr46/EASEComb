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
          <h1><i class="fas fa-edit text-primary mr-2"></i>Editar Chofer</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">INICIO</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('chofer_mostrar') ?>">Choferes</a></li>
            <li class="breadcrumb-item active">Editar</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-8 offset-md-2">
          <div class="card card-warning">
            <div class="card-header">
              <h3 class="card-title">
                Editando chofer: <strong><?= esc($chofer['nombre_completo']) ?></strong>
              </h3>
            </div>

            <form method="POST" action="<?= site_url('chofer_actualizar/' . $chofer['id_chofer']) ?>">
              <?= csrf_field(); ?>
              <div class="card-body">

                <div class="row">
                  <div class="form-group col-md-6">
                    <label for="nombre_completo">Nombre Completo *</label>
                    <input type="text" name="nombre_completo" id="nombre_completo" class="form-control"
                           value="<?= old('nombre_completo', $chofer['nombre_completo']) ?>" required maxlength="150">
                    <p class="text-danger mb-0"><?= session('errors.nombre_completo') ?></p>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="carnet_identidad">Carnet de Identidad *</label>
                    <input type="text" name="carnet_identidad" id="carnet_identidad" class="form-control"
                           value="<?= old('carnet_identidad', $chofer['carnet_identidad']) ?>" required minlength="11" maxlength="11" pattern="[0-9]{11}" inputmode="numeric" title="Introduzca los 11 dígitos del carnet de identidad">
                    <p class="text-danger mb-0"><?= session('errors.carnet_identidad') ?></p>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-md-6">
                    <label for="licencia_conduccion">Licencia de Conducción</label>
                    <input type="text" name="licencia_conduccion" id="licencia_conduccion" class="form-control"
                           value="<?= old('licencia_conduccion', $chofer['licencia_conduccion']) ?>" maxlength="30">
                    <p class="text-danger mb-0"><?= session('errors.licencia_conduccion') ?></p>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="id_ueb">UEB</label>
                    <select name="id_ueb" id="id_ueb" class="form-control">
                      <option value="">— Sin UEB asignada —</option>
                      <?php foreach ($ueb as $u): ?>
                        <option value="<?= $u['id_ueb'] ?>"
                          <?= (string) old('id_ueb', $chofer['id_ueb']) === (string) $u['id_ueb'] ? 'selected' : '' ?>>
                          <?= esc($u['nombre_ueb']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <p class="text-danger mb-0"><?= session('errors.id_ueb') ?></p>
                  </div>
                </div>

                <div class="row mt-3">
                  <div class="form-group col-md-6">
                    <label for="activo">Estado</label>
                    <select name="activo" id="activo" class="form-control">
                      <option value="1" <?= old('activo', $chofer['activo']) == 1 ? 'selected' : '' ?>>Activo</option>
                      <option value="0" <?= old('activo', $chofer['activo']) == 0 ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                  </div>
                </div>

              </div>
              <div class="card-footer">
                <button type="button" onclick="history.back()" class="btn btn-outline-danger float-right ml-2">
                  <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="submit" class="btn btn-primary float-right">
                  <i class="fas fa-save"></i> Actualizar
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?= $footer; ?>
<?= $fin; ?>
<?= $scripts; ?>