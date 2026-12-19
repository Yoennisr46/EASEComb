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
          <h1><i class="fas fa-edit text-primary mr-2"></i>Editar vehículo</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">INICIO</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('vehiculo_mostrar') ?>">Vehículos</a></li>
            <li class="breadcrumb-item active">Editar</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-10 offset-md-1">
          <div class="card card-warning">
            <div class="card-header">
              <h3 class="card-title">
                Editando vehículo con chapa <strong><?= esc($vehiculo['chapa']) ?></strong>
              </h3>
            </div>

            <form method="POST" action="<?= site_url('vehiculo_actualizar/' . $vehiculo['id_vehiculo']) ?>">
              <?= csrf_field(); ?>
              <div class="card-body">

                <div class="row">
                  <div class="form-group col-md-4">
                    <label for="chapa">Chapa *</label>
                    <input type="text" name="chapa" id="chapa" class="form-control"
                           value="<?= old('chapa', $vehiculo['chapa']) ?>" maxlength="15" pattern="[A-Za-z0-9]{1,15}" title="Use solo letras y números" required>
                    <p class="text-danger mb-0"><?= session('errors.chapa') ?></p>
                  </div>
                  <div class="form-group col-md-4">
                    <label for="tipo_vehiculo">Tipo de vehículo</label>
                    <input type="text" name="tipo_vehiculo" id="tipo_vehiculo" class="form-control"
                           value="<?= old('tipo_vehiculo', $vehiculo['tipo_vehiculo']) ?>" maxlength="50">
                  </div>
                  <div class="form-group col-md-4">
                    <label for="capacidad_t">Capacidad (t)</label>
                    <input type="number" step="0.01" min="0.01" name="capacidad_t" id="capacidad_t"
                           class="form-control" value="<?= old('capacidad_t', $vehiculo['capacidad_t']) ?>">
                    <p class="text-danger mb-0"><?= session('errors.capacidad_t') ?></p>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-md-4">
                    <label for="marca">Marca</label>
                    <input type="text" name="marca" id="marca" class="form-control"
                           value="<?= old('marca', $vehiculo['marca']) ?>" maxlength="50">
                  </div>
                  <div class="form-group col-md-4">
                    <label for="modelo">Modelo</label>
                    <input type="text" name="modelo" id="modelo" class="form-control"
                           value="<?= old('modelo', $vehiculo['modelo']) ?>" maxlength="50">
                  </div>
                  <div class="form-group col-md-4">
                    <label for="anno">Año</label>
                    <input type="number" min="1901" max="2100" name="anno" id="anno"
                           class="form-control" value="<?= old('anno', $vehiculo['anno']) ?>">
                    <p class="text-danger mb-0"><?= session('errors.anno') ?></p>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-md-6">
                    <label for="estado_tecnico">Estado técnico *</label>
                    <select name="estado_tecnico" id="estado_tecnico" class="form-control" required>
                      <?php foreach (['Bueno', 'Regular', 'Malo'] as $op): ?>
                        <option value="<?= $op ?>"
                          <?= old('estado_tecnico', $vehiculo['estado_tecnico']) === $op ? 'selected' : '' ?>>
                          <?= $op ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="tipo_combustible">Tipo de combustible *</label>
                    <select name="tipo_combustible" id="tipo_combustible" class="form-control" required>
                      <?php foreach (['Diesel' => 'Diésel', 'Gasolina' => 'Gasolina'] as $val => $lbl): ?>
                        <option value="<?= $val ?>"
                          <?= old('tipo_combustible', $vehiculo['tipo_combustible']) === $val ? 'selected' : '' ?>>
                          <?= $lbl ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-md-6">
                    <label for="norma_consumo">Norma de consumo *</label>
                    <input type="number" step="0.01" min="0.01" name="norma_consumo" id="norma_consumo"
                           class="form-control" value="<?= old('norma_consumo', $vehiculo['norma_consumo']) ?>" required>
                    <p class="text-danger mb-0"><?= session('errors.norma_consumo') ?></p>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="unidad_norma">Unidad de la norma *</label>
                    <select name="unidad_norma" id="unidad_norma" class="form-control" required>
                      <?php foreach (['L/100km', 'L/h'] as $op): ?>
                        <option value="<?= $op ?>"
                          <?= old('unidad_norma', $vehiculo['unidad_norma']) === $op ? 'selected' : '' ?>>
                          <?= $op ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-md-6">
                    <label for="id_ueb">UEB *</label>
                    <select name="id_ueb" id="id_ueb" class="form-control" required>
                      <option value="">— Seleccione UEB —</option>
                      <?php foreach ($ueb as $u): ?>
                        <option value="<?= $u['id_ueb'] ?>"
                          <?= (string) old('id_ueb', $vehiculo['id_ueb']) === (string) $u['id_ueb'] ? 'selected' : '' ?>>
                          <?= esc($u['nombre_ueb']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <p class="text-danger mb-0"><?= session('errors.id_ueb') ?></p>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="activo">Estado del registro</label>
                    <select name="activo" id="activo" class="form-control">
                      <option value="1" <?= old('activo', $vehiculo['activo']) == 1 ? 'selected' : '' ?>>Activo</option>
                      <option value="0" <?= old('activo', $vehiculo['activo']) == 0 ? 'selected' : '' ?>>Inactivo</option>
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