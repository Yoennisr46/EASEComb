<?= $head ?><?= $body ?><?= $topmenu ?><?= $left_menu ?><?= $control_sidebar ?>
<div class="content-wrapper"><section class="content-header"><div class="container-fluid"><h1><?= esc($modo==='crear'?'Nuevo: ':'Editar: ') ?><?= esc($titulo) ?></h1></div></section>
<section class="content"><div class="container-fluid"><div class="card"><div class="card-body">
<?php if(session()->getFlashdata('errors')): ?><div class="alert alert-danger"><ul><?php foreach(session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul></div><?php endif ?>
<?php if(session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
<form method="post" action="<?= base_url($mod.($modo==='crear'?'_guardar':'_actualizar/'.(int)$registro[$config['pk']])) ?>">
<?= csrf_field() ?>
<?php foreach($config['fields'] as $name=>$field): $value=$field[1]==='password'?'':old($name,$registro[$name]??''); if($field[1]==='datetime-local' && $value) $value=str_replace(' ','T',substr((string)$value,0,16)); ?>
<div class="form-group"><label for="<?= esc($name) ?>"><?= esc($field[0]) ?><?= $field[2]?' *':'' ?></label>
<?php if($field[1]==='select'): $opts=is_array($field[4]??null)?$field[4]:($options[$field[4]]??[]); ?>
<select class="form-control" id="<?= esc($name) ?>" name="<?= esc($name) ?>" <?= $field[2]?'required':'' ?>><option value="">-- Seleccione --</option><?php foreach($opts as $k=>$v): ?><option value="<?= esc((string)$k) ?>" <?= (string)$value===(string)$k?'selected':'' ?>><?= esc($v) ?></option><?php endforeach ?></select>
<?php elseif($field[1]==='textarea'): ?><textarea class="form-control" id="<?= esc($name) ?>" name="<?= esc($name) ?>" maxlength="<?= (int)$field[3] ?>"><?= esc((string)$value) ?></textarea>
<?php else: ?><input class="form-control" id="<?= esc($name) ?>" name="<?= esc($name) ?>" type="<?= ($mod==='tarjeta' && $name==='numero_tarjeta')?'text':esc($field[1]) ?>" value="<?= esc((string)$value) ?>" maxlength="<?= (int)$field[3] ?>" <?= ($field[2] || ($name==='contrasena' && $modo==='crear'))?'required':'' ?> <?= ($mod==='tarjeta' && $name==='numero_tarjeta')?'inputmode="numeric" pattern="[0-9]+" title="Introduzca solo números"':'' ?> <?= $field[1]==='number'?'min="0" step="0.01"':'' ?>><?php endif ?>
</div><?php endforeach ?>
<?php if($mod==='usuario'): ?><div class="form-group"><label for="confirmar_contrasena">Confirmar contraseña</label><input class="form-control" id="confirmar_contrasena" name="confirmar_contrasena" type="password" minlength="8" maxlength="255" <?= $modo==='crear'?'required':'' ?> autocomplete="new-password"></div><?php endif ?>
<button class="btn btn-primary" type="submit">Guardar</button> <a class="btn btn-secondary" href="<?= base_url($mod.'_mostrar') ?>">Cancelar</a>
</form></div></div></div></section></div><?= $footer ?><?= $scripts ?><?= $fin ?>
