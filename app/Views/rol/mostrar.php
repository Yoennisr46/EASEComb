<?= $head; ?>
</head>
<?= $body; ?>
<?= $topmenu; ?>
<?= $left_menu; ?>
<?= $control_sidebar; ?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid">
    <h1>Gestión de roles</h1>
  </div></section>
  <section class="content"><div class="container-fluid">
    <?php if (session('mensaje')): ?><div class="alert alert-success"><?= esc(session('mensaje')) ?></div><?php endif; ?>
    <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>
    <div class="card">
      <div class="card-header"><a href="<?= site_url('rol_insertar') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Registrar rol</a></div>
      <div class="card-body table-responsive">
        <table id="example1" class="table table-bordered table-striped">
          <thead><tr><th>Rol</th><th>Nivel de acceso</th><th class="no-export">Acciones</th></tr></thead>
          <tbody>
          <?php foreach ($roles as $fila): ?>
            <tr>
              <td><?= esc($fila['nombre_rol']) ?></td>
              <td><?= esc($fila['nivel_permiso']) ?></td>
              <td class="no-export">
                <a class="btn btn-info btn-sm" href="<?= site_url('rol_editar/' . $fila['id_rol']) ?>">Editar</a>
                <a class="btn btn-danger btn-sm" href="<?= site_url('rol_eliminar_confirm/' . $fila['id_rol']) ?>">Eliminar</a>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div></section>
</div>
<?= $footer; ?><?= $fin; ?><?= $scripts; ?>
