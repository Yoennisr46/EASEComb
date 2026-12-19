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
          <h1><i class="fas fa-plus-circle text-primary mr-2"></i>Registrar vehículo</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">INICIO</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('vehiculo_mostrar') ?>">Vehículos</a></li>
            <li class="breadcrumb-item active">Registrar</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-10 offset-md-1">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Datos del vehículo</h3>
            </div>

            <form method="POST" action="<?= site_url('vehiculo_guardar') ?>">
              <?= csrf_field(); ?>
              <div class="card-body">

                <div class="row">
                  <div class="form-group col-md-4">
                    <label for="chapa">Chapa *</label>
                    <input type="text" name="chapa" id="chapa" class="form-control"
                           value="<?= old('chapa') ?>" placeholder="Ej: B001547" maxlength="15" pattern="[A-Za-z0-9]{1,15}" required title="Use solo letras y números">
                    <p class="text-danger mb-0"><?= session('errors.chapa') ?></p>
                  </div>
                  <div class="form-group col-md-4">
                    <label for="tipo_vehiculo">Tipo de vehículo</label>
                    <input type="text" name="tipo_vehiculo" id="tipo_vehiculo" class="form-control"
                           value="<?= old('tipo_vehiculo') ?>" placeholder="Ej: C/Volteo, C/Plataforma" maxlength="50">
                  </div>
                  <div class="form-group col-md-4">
                    <label for="capacidad_t">Capacidad (t)</label>
                    <input type="number" step="0.01" min="0.01" name="capacidad_t" id="capacidad_t"
                           class="form-control" value="<?= old('capacidad_t') ?>" placeholder="Ej: 3.5">
                    <p class="text-danger mb-0"><?= session('errors.capacidad_t') ?></p>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-md-4">
                    <label for="marca">Marca</label>
                    <input type="text" name="marca" id="marca" class="form-control"
                           value="<?= old('marca') ?>" placeholder="Ej: ZIL, GAZ, LIAZ" maxlength="50">
                  </div>
                  <div class="form-group col-md-4">
                    <label for="modelo">Modelo</label>
                    <input type="text" name="modelo" id="modelo" class="form-control"
                           value="<?= old('modelo') ?>" placeholder="Ej: ZIL-130" maxlength="50">
                  </div>
                  <div class="form-group col-md-4">
                    <label for="anno">Año</label>
                    <input type="number" min="1901" max="2100" name="anno" id="anno"
                           class="form-control" value="<?= old('anno') ?>" placeholder="Ej: 1989">
                    <p class="text-danger mb-0"><?= session('errors.anno') ?></p>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-md-6">
                    <label for="estado_tecnico">Estado técnico *</label>
                    <select name="estado_tecnico" id="estado_tecnico" class="form-control" required>
                      <option value="">— Seleccione —</option>
                      <option value="Bueno"   <?= old('estado_tecnico') === 'Bueno'   ? 'selected' : '' ?>>Bueno</option>
                      <option value="Regular" <?= old('estado_tecnico') === 'Regular' ? 'selected' : '' ?>>Regular</option>
                      <option value="Malo"    <?= old('estado_tecnico') === 'Malo'    ? 'selected' : '' ?>>Malo</option>
                    </select>
                    <p class="text-danger mb-0"><?= session('errors.estado_tecnico') ?></p>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="tipo_combustible">Tipo de combustible *</label>
                    <select name="tipo_combustible" id="tipo_combustible" class="form-control" required>
                      <option value="">— Seleccione —</option>
                      <option value="Diesel"   <?= old('tipo_combustible') === 'Diesel'   ? 'selected' : '' ?>>Diésel</option>
                      <option value="Gasolina" <?= old('tipo_combustible') === 'Gasolina' ? 'selected' : '' ?>>Gasolina</option>
                    </select>
                    <p class="text-danger mb-0"><?= session('errors.tipo_combustible') ?></p>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-md-6">
                    <label for="norma_consumo">Norma de consumo *</label>
                    <input type="number" step="0.01" min="0.01" name="norma_consumo" id="norma_consumo"
                           class="form-control" value="<?= old('norma_consumo') ?>" placeholder="Ej: 3.8" required>
                    <p class="text-danger mb-0"><?= session('errors.norma_consumo') ?></p>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="unidad_norma">Unidad de la norma *</label>
                    <select name="unidad_norma" id="unidad_norma" class="form-control" required>
                      <option value="L/100km" <?= old('unidad_norma', 'L/100km') === 'L/100km' ? 'selected' : '' ?>>L/100km</option>
                      <option value="L/h"     <?= old('unidad_norma') === 'L/h'      ? 'selected' : '' ?>>L/h</option>
                    </select>
                    <p class="text-danger mb-0"><?= session('errors.unidad_norma') ?></p>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-md-6">
                    <label for="id_ueb">UEB *</label>
                    <select name="id_ueb" id="id_ueb" class="form-control" required>
                      <option value="">— Seleccione UEB —</option>
                      <?php foreach ($ueb as $u): ?>
                        <option value="<?= $u['id_ueb'] ?>"
                          <?= (string) old('id_ueb') === (string) $u['id_ueb'] ? 'selected' : '' ?>>
                          <?= esc($u['nombre_ueb']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <p class="text-danger mb-0"><?= session('errors.id_ueb') ?></p>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="activo">Estado del registro</label>
                    <select name="activo" id="activo" class="form-control">
                      <option value="1" <?= old('activo', '1') === '1' ? 'selected' : '' ?>>Activo</option>
                      <option value="0" <?= old('activo') === '0' ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                  </div>
                </div>

                <div class="alert alert-info mt-3">
                  <h6><i class="fas fa-info-circle mr-1"></i> Información importante</h6>
                  <ul class="mb-0">
                    <li>Los campos marcados con <strong>*</strong> son obligatorios.</li>
                    <li>La norma de consumo debe expresarse en la unidad seleccionada.</li>
                    <li>La chapa debe ser única en todo el sistema.</li>
                  </ul>
                </div>

              </div>
              <div class="card-footer">
                <button type="button" onclick="history.back()" class="btn btn-outline-danger float-right ml-2">
                  <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="submit" class="btn btn-primary float-right">
                  <i class="fas fa-save"></i> Registrar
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