<?= $head ?><?= $body ?><?= $topmenu ?><?= $left_menu ?><?= $control_sidebar ?>
<div class="content-wrapper"><section class="content-header"><div class="container-fluid"><h1><?= esc($titulo) ?></h1></div></section>
<section class="content"><div class="container-fluid"><div class="card"><div class="card-body">
<?php if(session()->getFlashdata('errors')): ?><div class="alert alert-danger"><ul><?php foreach(session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul></div><?php endif ?>
<?php if(session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
<form method="post" enctype="multipart/form-data" action="<?= base_url('perfil_actualizar/'.(int)$usuarioPerfil['id_usuario']) ?>"><?= csrf_field() ?>
<div class="form-group"><label>Foto de perfil (JPG, PNG o WEBP; máximo 2 MB)</label><div class="mb-2"><img src="<?= base_url('img/personas/'.rawurlencode($fotoPerfil??'muestra.png')) ?>" alt="Foto actual" class="img-circle" style="width:110px;height:110px;object-fit:cover" onerror="this.src='<?= base_url('img/personas/muestra.png') ?>'"></div><input class="form-control-file" type="file" name="foto_perfil" accept="image/jpeg,image/png,image/webp"><small class="form-text text-muted">Si no selecciona una imagen, se conserva la foto actual.</small></div>
<div class="form-group"><label>Nombre de usuario</label><input class="form-control" name="nombre_usuario" value="<?= esc(old('nombre_usuario',$usuarioPerfil['nombre_usuario'])) ?>" minlength="3" maxlength="50" required></div>
<div class="form-group"><label>Nueva contraseña (opcional)</label><input class="form-control" type="password" name="contrasena" minlength="8" maxlength="255" autocomplete="new-password"></div>
<div class="form-group"><label>Confirmar nueva contraseña</label><input class="form-control" type="password" name="confirmar_contrasena" autocomplete="new-password"></div>
<button class="btn btn-primary">Guardar cambios</button> <a class="btn btn-secondary" href="<?= base_url('perfil_mostrar/'.(int)$usuarioPerfil['id_usuario']) ?>">Cancelar</a>
</form></div></div></div></section></div>
<?= $footer ?><?= $scripts ?><?= $fin ?>