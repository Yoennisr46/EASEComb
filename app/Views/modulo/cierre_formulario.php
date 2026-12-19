<?= $head ?><?= $body ?><?= $topmenu ?><?= $left_menu ?><?= $control_sidebar ?>
<div class="content-wrapper"><section class="content-header"><div class="container-fluid"><h1><?= esc($titulo) ?></h1></div></section>
<section class="content"><div class="container-fluid"><div class="card"><div class="card-body">
<?php if(session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
<form method="post" action="<?= base_url('cierre_guardar') ?>"><?= csrf_field() ?>
<div class="form-group"><label>UEB</label><select class="form-control" name="id_ueb" required><option value="">Seleccione</option><?php foreach($uebs as $u): ?><option value="<?= (int)$u['id_ueb'] ?>"><?= esc($u['nombre_ueb']) ?></option><?php endforeach ?></select></div>
<div class="form-group"><label>Periodo (mes)</label><input class="form-control" type="date" name="periodo" value="<?= date('Y-m-01') ?>" required></div>
<div class="form-group"><label>Observaciones</label><textarea class="form-control" name="observaciones" maxlength="1000"></textarea></div>
<p class="text-muted">El cierre se bloqueará si existen movimientos pendientes o viajes abiertos del periodo.</p>
<button class="btn btn-primary">Cerrar periodo</button> <a class="btn btn-secondary" href="<?= base_url('cierre_mostrar') ?>">Cancelar</a>
</form></div></div></div></section></div><?= $footer ?><?= $scripts ?><?= $fin ?>
