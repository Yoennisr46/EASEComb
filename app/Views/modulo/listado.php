<?= $head ?>
<?= $body ?>
<?= $topmenu ?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1><?= esc($titulo) ?></h1></div></section>
  <section class="content"><div class="container-fluid">
    <?php if (session()->getFlashdata('mensaje')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('mensaje')) ?></div><?php endif ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
    <div class="card"><div class="card-header">
      <?php if ($actions && !in_array($mod,['cierre'],true)): ?><a class="btn btn-primary" href="<?= base_url($mod.'_insertar') ?>"><i class="fas fa-plus"></i> Nuevo registro</a><?php endif ?>
      <?php if ($mod==='cierre' && in_array((string)session('rol'),['90','100'],true)): ?><a class="btn btn-primary" href="<?= base_url('cierre_nuevo') ?>">Cerrar periodo</a><?php endif ?>
      <?php if ($mod==='movimiento'): ?><a class="btn btn-outline-secondary" href="<?= base_url('movimiento_pendientes') ?>">Ver pendientes</a><?php endif ?>
    </div><div class="card-body table-responsive">
      <table class="table table-bordered table-striped">
        <thead><tr>
          <?php if (!empty($rows)): foreach(array_keys($rows[0]) as $col): ?><th><?= esc(ucwords(str_replace('_',' ',$col))) ?></th><?php endforeach; endif ?>
          <?php if ($actions): ?><th>Acciones</th><?php endif ?>
        </tr></thead>
        <tbody>
        <?php foreach($rows as $row): ?><tr>
          <?php foreach($row as $value): ?><td><?= esc(is_scalar($value)||$value===null?(string)$value:json_encode($value,JSON_UNESCAPED_UNICODE)) ?></td><?php endforeach ?>
          <?php if ($actions): ?><td class="text-nowrap">
            <?php if (in_array($mod,['ueb','tarjeta','viaje','precio','usuario'],true)): ?>
              <a class="btn btn-sm btn-warning" href="<?= base_url($mod.'_editar/'.(int)$row[$pk]) ?>">Editar</a>
              <form class="d-inline" method="post" action="<?= base_url($mod.'_eliminar/'.(int)$row[$pk]) ?>" onsubmit="return confirm('¿Eliminar definitivamente este registro?')"><?= csrf_field() ?><button class="btn btn-sm btn-danger" type="submit">Eliminar</button></form>
            <?php elseif($mod==='movimiento' && ($row['estado']??'')==='PENDIENTE'): ?>
              <?php if(in_array((string)session('rol'),['90','100'],true)): ?>
                <form class="d-inline" method="post" action="<?= base_url('movimiento_aprobar/'.(int)$row[$pk]) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-success">Aprobar</button></form>
                <form class="d-inline" method="post" action="<?= base_url('movimiento_rechazar/'.(int)$row[$pk]) ?>"><?= csrf_field() ?><input name="motivo" placeholder="Motivo obligatorio" required class="form-control form-control-sm d-inline" style="width:160px"><button class="btn btn-sm btn-danger">Rechazar</button></form>
              <?php endif ?>
              <?php if((string)session('rol')==='100'): ?><form class="d-inline" method="post" action="<?= base_url('movimiento_eliminar/'.(int)$row[$pk]) ?>" onsubmit="return confirm('¿Eliminar este movimiento pendiente?')"><?= csrf_field() ?><button class="btn btn-sm btn-danger">Eliminar</button></form><?php endif ?>
            <?php elseif($mod==='movimiento' && ($row['estado']??'')==='RECHAZADO' && (string)session('rol')==='100'): ?>
              <form class="d-inline" method="post" action="<?= base_url('movimiento_eliminar/'.(int)$row[$pk]) ?>" onsubmit="return confirm('¿Eliminar este movimiento rechazado?')"><?= csrf_field() ?><button class="btn btn-sm btn-danger">Eliminar</button></form>
            <?php elseif($mod==='cierre'): ?><a class="btn btn-sm btn-info" href="<?= base_url('reporte_mostrar?mes='.date('n',strtotime($row['periodo'])).'&anio='.date('Y',strtotime($row['periodo']))) ?>">Ver reporte</a><?php endif ?>
          </td><?php endif ?>
        </tr><?php endforeach ?>
        <?php if(empty($rows)): ?><tr><td colspan="20" class="text-center">No hay registros para mostrar.</td></tr><?php endif ?>
        </tbody>
      </table>
    </div></div>
  </div></section>
</div>
<?= $footer ?><?= $control_sidebar ?><?= $scripts ?><?= $fin ?>
