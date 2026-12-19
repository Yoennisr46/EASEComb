<?= $head; ?>
</head>
<?= $body; ?><?= $topmenu; ?><?= $left_menu; ?><?= $control_sidebar; ?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Editar rol</h1></div></section>
  <section class="content"><div class="container-fluid"><div class="row"><div class="col-md-6">
    <div class="card card-warning">
      <form method="post" action="<?= site_url('rol_actualizar/' . $id) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="card-body">
          <div class="form-group">
            <label for="nombre_rol">Nombre del rol *</label>
            <input id="nombre_rol" name="nombre_rol" class="form-control" type="text" required minlength="2" maxlength="50" value="<?= esc(old('nombre_rol', $rol['nombre_rol'])) ?>">
            <small class="text-danger"><?= esc(session('errors.nombre_rol') ?? '') ?></small>
          </div>
          <div class="form-group">
            <label for="nivel_permiso">Nivel de acceso *</label>
            <input id="nivel_permiso" name="nivel_permiso" class="form-control" type="number" required min="0" max="100" step="1" value="<?= esc(old('nivel_permiso', $rol['nivel_permiso'])) ?>">
            <small class="text-danger"><?= esc(session('errors.nivel_permiso') ?? '') ?></small>
          </div>
        </div>
        <div class="card-footer">
          <a href="<?= site_url('rol_mostrar') ?>" class="btn btn-secondary">Cancelar</a>
          <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </div>
      </form>
    </div>
  </div></div></div></section>
</div>
<?= $footer; ?><?= $fin; ?><?= $scripts; ?>
