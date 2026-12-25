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
          <h1><i class="fas fa-truck text-primary mr-2"></i>Vehículos registrados (BC-1)</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">INICIO</a></li>
            <li class="breadcrumb-item active">Vehículos</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">

      <!-- Tarjeta resumen del BC-1 -->
      <div class="row mb-3">
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?= $totalVehiculos ?></h3>
              <p>Total de vehículos</p>
            </div>
            <div class="icon"><i class="fas fa-truck"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $resumenEstados['Bueno'] ?></h3>
              <p>Estado técnico: Bueno</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= $resumenEstados['Regular'] ?></h3>
              <p>Estado técnico: Regular</p>
            </div>
            <div class="icon"><i class="fas fa-exclamation-circle"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?= $resumenEstados['Malo'] ?></h3>
              <p>Estado técnico: Malo</p>
            </div>
            <div class="icon"><i class="fas fa-times-circle"></i></div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <?php if (session('mensaje')): ?><div class="alert alert-success"><?= esc(session('mensaje')) ?></div><?php endif; ?>
              <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>

              <!-- Botón FUERA de la tabla (corrige bug del original) -->
              <a href="<?= site_url('vehiculo_insertar') ?>" class="btn btn-primary mb-3">
                <i class="fas fa-plus-circle mr-1"></i> Registrar vehículo
              </a>

              <table id="example1" class="table table-bordered table-striped table-hover">
                <thead>
                  <tr>
                    <th>Chapa</th>
                    <th>Tipo</th>
                    <th>Capacidad (t)</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Estado técnico</th>
                    <th>Combustible</th>
                    <th>Norma consumo</th>
                    <th>UEB</th>
                    <th>Activo</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($vehiculos as $fila): ?>
                    <tr id="fila-<?= $fila['id_vehiculo'] ?>">
                      <td><strong><?= esc($fila['chapa']) ?></strong></td>
                      <td><?= esc($fila['tipo_vehiculo'] ?? '—') ?></td>
                      <td><?= $fila['capacidad_t'] !== null ? number_format($fila['capacidad_t'], 2) : '—' ?></td>
                      <td><?= esc($fila['marca'] ?? '—') ?></td>
                      <td><?= esc($fila['modelo'] ?? '—') ?></td>
                      <td><?= esc($fila['anno'] ?? '—') ?></td>
                      <td>
                        <?php
                          $estadoColor = [
                            'Bueno'   => 'success',
                            'Regular' => 'warning',
                            'Malo'    => 'danger'
                          ][$fila['estado_tecnico']] ?? 'secondary';
                        ?>
                        <span class="badge badge-<?= $estadoColor ?>"><?= esc($fila['estado_tecnico']) ?></span>
                      </td>
                      <td>
                        <?php
                          $combColor = $fila['tipo_combustible'] === 'Diesel' ? 'primary' : 'warning';
                        ?>
                        <span class="badge badge-<?= $combColor ?>"><?= esc($fila['tipo_combustible'] === 'Diesel' ? 'Diésel' : 'Gasolina') ?></span>
                      </td>
                      <td><?= number_format($fila['norma_consumo'], 2) ?> <?= esc($fila['unidad_norma']) ?></td>
                      <td><?= esc($fila['nombre_ueb'] ?? '—') ?></td>
                      <td>
                        <?php if ($fila['activo']): ?>
                          <span class="badge badge-success">Activo</span>
                        <?php else: ?>
                          <span class="badge badge-secondary">Inactivo</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <a class="btn btn-outline-info btn-sm"
                           href="<?= base_url('vehiculo_editar/' . $fila['id_vehiculo']) ?>">
                          <i class="fas fa-edit"></i> Editar
                        </a>
                        <a class="btn btn-outline-danger btn-sm" href="<?= site_url('vehiculo_eliminar_confirm/' . $fila['id_vehiculo']) ?>">
                            <i class="fas fa-trash"></i> Eliminar
                          </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th>Chapa</th>
                    <th>Tipo</th>
                    <th>Capacidad (t)</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Estado técnico</th>
                    <th>Combustible</th>
                    <th>Norma consumo</th>
                    <th>UEB</th>
                    <th>Activo</th>
                    <th>Acciones</th>
                  </tr>
                </tfoot>
              </table>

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

<?php if (session('mensaje')): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (window.Swal) {
        Swal.fire({
          icon: 'success',
          title: '¡Acción realizada!',
          text: <?= json_encode(session('mensaje')) ?>,
          showConfirmButton: false,
          timer: 2000
        });
      }
    });
  </script>
<?php endif; ?>

<?php if (session('error')): ?>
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