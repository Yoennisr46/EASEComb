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
          <h1><i class="fas fa-user-tie text-primary mr-2"></i>Choferes Registrados</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>">INICIO</a></li>
            <li class="breadcrumb-item active">Choferes</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <?php if (session('mensaje')): ?><div class="alert alert-success"><?= esc(session('mensaje')) ?></div><?php endif; ?>
              <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>

              <a href="<?= site_url('chofer_insertar') ?>" class="btn btn-primary mb-3">
                <i class="fas fa-plus-circle mr-1"></i> Registrar chofer
              </a>

              <table id="example1" class="table table-bordered table-striped table-hover">
                <thead>
                  <tr>
                    <th>Carnet de Identidad</th>
                    <th>Nombre Completo</th>
                    <th>Licencia de Conducción</th>
                    <th>UEB</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($choferes as $fila): ?>
                    <tr id="fila-<?= $fila['id_chofer'] ?>">
                      <td><strong><?= esc($fila['carnet_identidad']) ?></strong></td>
                      <td><?= esc($fila['nombre_completo']) ?></td>
                      <td><?= esc($fila['licencia_conduccion'] ?? '—') ?></td>
                      <td><?= esc($fila['nombre_ueb'] ?? 'Sin UEB') ?></td>
                      <td>
                        <?php if ($fila['activo']): ?>
                          <span class="badge badge-success">Activo</span>
                        <?php else: ?>
                          <span class="badge badge-secondary">Inactivo</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <a class="btn btn-outline-info btn-sm"
                           href="<?= base_url('chofer_editar/' . $fila['id_chofer']) ?>">
                          <i class="fas fa-edit"></i> Editar
                        </a>
                        <a class="btn btn-outline-danger btn-sm" href="<?= site_url('chofer_eliminar_confirm/' . $fila['id_chofer']) ?>">
                          <i class="fas fa-trash"></i> Eliminar
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th>Carnet de Identidad</th>
                    <th>Nombre Completo</th>
                    <th>Licencia de Conducción</th>
                    <th>UEB</th>
                    <th>Estado</th>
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