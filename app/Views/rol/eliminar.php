<?= $head; ?>
</head>
<?= $body; ?><?= $topmenu; ?><?= $left_menu; ?><?= $control_sidebar; ?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1>Eliminar rol</h1></div></section>
  <section class="content"><div class="container-fluid"><div class="row justify-content-center"><div class="col-md-7">
    <div class="card card-outline card-danger">
      <div class="card-body">
        <h4>¿Confirma que desea eliminar el rol «<?= esc($rol['nombre_rol']) ?>»?</h4>
        <?php if ($usuariosAsignados > 0): ?>
          <div class="alert alert-warning">Este rol está asignado a <?= (int) $usuariosAsignados ?> usuario(s). Reasigne los usuarios antes de eliminarlo.</div>
        <?php else: ?>
          <p>La eliminación será permanente y no podrá deshacerse.</p>
        <?php endif; ?>
        <form method="post" action="<?= site_url('rol_eliminar/' . $id) ?>">
          <?= csrf_field() ?>
          <a href="<?= site_url('rol_mostrar') ?>" class="btn btn-secondary">Cancelar</a>
          <button type="submit" class="btn btn-danger" <?= $usuariosAsignados > 0 ? 'disabled' : '' ?>>Eliminar definitivamente</button>
        </form>
      </div>
    </div>
  </div></div></div></section>
</div>
<?= $footer; ?><?= $fin; ?><?= $scripts; ?>
