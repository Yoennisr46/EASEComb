<?= $head ?><?= $body ?><?= $topmenu ?><?= $left_menu ?><?= $control_sidebar ?>
<div class="content-wrapper">
<section class="content-header"><div class="container-fluid"><h1><?= esc($titulo) ?></h1></div></section>
<section class="content"><div class="container-fluid"><div class="card"><div class="card-body">
<?php if(session()->getFlashdata('mensaje')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('mensaje')) ?></div><?php endif ?>
<div class="row align-items-center">
 <div class="col-md-3 text-center"><img src="<?= base_url('img/personas/'.rawurlencode($fotoPerfil??'muestra.png')) ?>" alt="Foto de perfil" class="img-circle elevation-2 mb-3" style="width:150px;height:150px;object-fit:cover" onerror="this.src='<?= base_url('img/personas/muestra.png') ?>'"></div>
 <div class="col-md-9"><dl class="row">
 <dt class="col-sm-3">Usuario</dt><dd class="col-sm-9"><?= esc($usuarioPerfil['nombre_usuario']) ?></dd>
 <dt class="col-sm-3">Rol</dt><dd class="col-sm-9"><?= esc($usuarioPerfil['nombre_rol']??'') ?></dd>
 <dt class="col-sm-3">UEB</dt><dd class="col-sm-9"><?= esc($usuarioPerfil['nombre_ueb']??'No asignada') ?></dd>
 </dl><a class="btn btn-primary" href="<?= base_url('perfil_editar/'.(int)$usuarioPerfil['id_usuario']) ?>"><i class="fas fa-user-edit mr-1"></i>Editar perfil</a></div>
</div></div></div></div></section></div>
<?= $footer ?><?= $scripts ?><?= $fin ?>