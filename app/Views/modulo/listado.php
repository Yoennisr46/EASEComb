<?= $head ?><?= $body ?><?= $topmenu ?><?= $left_menu ?><?= $control_sidebar ?>
<?php
$columnas = [
    'ueb' => ['nombre_ueb'=>'Unidad empresarial','codigo_reeup'=>'Código REEUP','activo'=>'Estado'],
    'tarjeta' => ['numero_tarjeta'=>'Tarjeta magnética','vehiculo'=>'Vehículo','ueb'=>'UEB','estado'=>'Estado','saldo_litros'=>'Saldo (L)','saldo_importe'=>'Saldo (CUP)'],
    'movimiento' => ['fecha_hora'=>'Fecha y hora','tipo_combustible'=>'Combustible registrado','numero_tarjeta'=>'Tarjeta','chapa'=>'Vehículo','tipo_nombre'=>'Tipo de movimiento','chofer_nombre'=>'Chofer','tarjeta_destino_numero'=>'Tarjeta destino','litros'=>'Litros','importe'=>'Importe (CUP)','estado'=>'Estado'],
    'viaje' => ['chapa'=>'Vehículo','chofer_nombre'=>'Chofer','nombre_ueb'=>'UEB','fecha_salida'=>'Salida','fecha_llegada'=>'Llegada','origen'=>'Origen','destino'=>'Destino','kilometros_recorridos'=>'Kilómetros','carga_transportada_t'=>'Carga (t)','litros_consumidos'=>'Consumo (L)'],
    'cierre' => ['periodo'=>'Periodo','nombre_ueb'=>'UEB','fecha_cierre'=>'Fecha de cierre','nombre_usuario'=>'Cerrado por','estado'=>'Estado'],
    'precio' => ['tipo_combustible'=>'Combustible','precio_litro'=>'Precio por litro (CUP)','fecha_vigencia'=>'Vigente desde'],
    'usuario' => ['nombre_usuario'=>'Usuario','nombre_rol'=>'Rol','nombre_ueb'=>'UEB','activo'=>'Estado'],
    'auditoria' => ['fecha_hora'=>'Fecha y hora','nombre_usuario'=>'Usuario','accion'=>'Acción','tabla_afectada'=>'Módulo afectado'],
];
$columnasActuales = $columnas[$mod] ?? [];
$nivelRol = (string) session('rol');
?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid">
    <div class="row mb-2"><div class="col-sm-8"><h1><?= esc($titulo) ?></h1></div>
      <div class="col-sm-4"><ol class="breadcrumb float-sm-right"><li class="breadcrumb-item"><a href="<?= base_url('inicio') ?>">INICIO</a></li><li class="breadcrumb-item active"><?= esc($titulo) ?></li></ol></div>
    </div>
  </div></section>
  <section class="content"><div class="container-fluid">
    <?php if (session()->getFlashdata('mensaje')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('mensaje')) ?></div><?php endif ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
    <div class="card">
      <div class="card-header">
        <?php if ($actions && !in_array($mod,['cierre','auditoria'],true)): ?>
          <a class="btn btn-primary" href="<?= base_url($mod.'_insertar') ?>"><i class="fas fa-plus"></i> Nuevo registro</a>
        <?php endif ?>
        <?php if ($mod==='cierre' && in_array($nivelRol,['90','100'],true)): ?>
          <a class="btn btn-primary" href="<?= base_url('cierre_nuevo') ?>"><i class="fas fa-lock"></i> Cerrar periodo</a>
        <?php endif ?>
        <?php if ($mod==='movimiento' && in_array($nivelRol,['90','100'],true)): ?>
          <a class="btn btn-warning ml-1" href="<?= base_url('movimiento_pendientes') ?>"><i class="fas fa-clipboard-check"></i> Revisar pendientes <span class="badge badge-light ml-1"><?= (int)($pendientesCount??0) ?></span></a>
        <?php endif ?>
      </div>
      <div class="card-body table-responsive">
        <table id="example1" class="table table-bordered table-striped table-hover">
          <thead><tr>
            <?php foreach ($columnasActuales as $campo=>$etiqueta): ?><th><?= esc($etiqueta) ?></th><?php endforeach ?>
            <?php if ($actions): ?><th class="no-export">Acciones</th><?php endif ?>
          </tr></thead>
          <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <?php foreach ($columnasActuales as $campo=>$etiqueta):
                $valor=$row[$campo]??null;
                $texto=$valor===null||$valor===''?'—':(string)$valor;
              ?>
                <td>
                  <?php if ($campo==='activo'): ?>
                    <?php if ((int)$valor===1): ?><span class="badge badge-success">Activo</span><?php else: ?><span class="badge badge-secondary">Inactivo</span><?php endif ?>
                  <?php elseif ($campo==='estado'): ?>
                    <?php $colores=['PENDIENTE'=>'warning','APROBADO'=>'success','RECHAZADO'=>'danger','ACTIVA'=>'success','INACTIVA'=>'secondary','EXTRAVIADA'=>'danger','CERRADO'=>'success','ABIERTO'=>'info']; ?>
                    <span class="badge badge-<?= esc($colores[$texto]??'secondary') ?>"><?= esc($texto) ?></span>
                  <?php elseif ($campo==='chapa' || $campo==='vehiculo'): ?>
                    <strong><?= esc($texto) ?></strong>
                    <?php $combustibleVehiculo = $row['vehiculo_tipo_combustible'] ?? (($campo === 'vehiculo') ? ($row['tipo_combustible'] ?? null) : null); ?>
                    <?php if ($combustibleVehiculo): ?>
                      <span class="badge badge-<?= $combustibleVehiculo === 'Diesel' ? 'primary' : 'warning' ?> ml-1">
                        <?= esc($combustibleVehiculo === 'Diesel' ? 'Diésel' : 'Gasolina') ?>
                      </span>
                    <?php endif ?>
                  <?php elseif (in_array($campo,['fecha_hora','fecha_salida','fecha_llegada','fecha_cierre'],true) && $valor): ?>
                    <?= esc(date('d/m/Y H:i',strtotime((string)$valor))) ?>
                  <?php elseif ($campo==='periodo' && $valor): ?>
                    <?= esc(date('m/Y',strtotime((string)$valor))) ?>
                  <?php elseif ($campo==='fecha_vigencia' && $valor): ?>
                    <?= esc(date('d/m/Y',strtotime((string)$valor))) ?>
                  <?php elseif (in_array($campo,['litros','saldo_litros','kilometros_recorridos','carga_transportada_t','litros_consumidos'],true) && is_numeric($valor)): ?>
                    <?= number_format((float)$valor,2) ?>
                  <?php elseif (in_array($campo,['importe','saldo_importe','precio_litro'],true) && is_numeric($valor)): ?>
                    <?= number_format((float)$valor,2) ?>
                  <?php elseif ($campo==='tipo_combustible'): ?>
                    <span class="badge badge-<?= $texto==='Diesel'?'primary':'warning' ?>"><?= esc($texto==='Diesel'?'Diésel':$texto) ?></span>
                  <?php else: ?>
                    <?= esc($texto) ?>
                  <?php endif ?>
                </td>
              <?php endforeach ?>
              <?php if ($actions): ?>
                <td class="text-nowrap no-export">
                  <?php if ($mod==='viaje'): ?>
                    <?php if (empty($row['fecha_llegada'])): ?>
                      <a class="btn btn-success btn-sm" href="<?= base_url('viaje_cerrar/'.(int)$row[$pk]) ?>"><i class="fas fa-flag-checkered"></i> Cerrar viaje</a>
                    <?php else: ?>
                      <span class="badge badge-success">Cerrado</span>
                    <?php endif ?>
                    <?php if (in_array($nivelRol,['90','100'],true)): ?>
                      <form class="d-inline" method="post" action="<?= base_url('viaje_eliminar/'.(int)$row[$pk]) ?>" onsubmit="return confirm('¿Eliminar este viaje? Los viajes con consumo registrado no pueden eliminarse.')">
                        <?= csrf_field() ?><button class="btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-trash"></i> Eliminar</button>
                      </form>
                    <?php endif ?>
                  <?php elseif (in_array($mod,['ueb','tarjeta','precio','usuario'],true)): ?>
                    <a class="btn btn-outline-info btn-sm" href="<?= base_url($mod.'_editar/'.(int)$row[$pk]) ?>"><i class="fas fa-edit"></i> Editar</a>
                    <form class="d-inline" method="post" action="<?= base_url($mod.'_eliminar/'.(int)$row[$pk]) ?>" onsubmit="return confirm('¿Eliminar definitivamente este registro?')">
                      <?= csrf_field() ?><button class="btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-trash"></i> Eliminar</button>
                    </form>
                  <?php elseif ($mod==='movimiento' && ($row['estado']??'')==='PENDIENTE'): ?>
                    <?php if (in_array($nivelRol,['90','100'],true)): ?>
                      <a class="btn btn-outline-warning btn-sm" href="<?= base_url('movimiento_pendientes') ?>"><i class="fas fa-clipboard-check"></i> Revisar</a>
                    <?php endif ?>
                    <?php if ($nivelRol==='100'): ?>
                      <form class="d-inline" method="post" action="<?= base_url('movimiento_eliminar/'.(int)$row[$pk]) ?>" onsubmit="return confirm('¿Eliminar este movimiento pendiente?')"><?= csrf_field() ?><button class="btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-trash"></i> Eliminar</button></form>
                    <?php endif ?>
                  <?php elseif ($mod==='movimiento' && $nivelRol==='100' && ($row['estado']??'')==='RECHAZADO'): ?>
                    <form class="d-inline" method="post" action="<?= base_url('movimiento_eliminar/'.(int)$row[$pk]) ?>" onsubmit="return confirm('¿Eliminar este movimiento rechazado?')"><?= csrf_field() ?><button class="btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-trash"></i> Eliminar</button></form>
                  <?php elseif ($mod==='cierre'): ?>
                    <a class="btn btn-outline-info btn-sm" href="<?= base_url('reporte_mostrar?mes='.date('n',strtotime($row['periodo'])).'&anio='.date('Y',strtotime($row['periodo']))) ?>"><i class="fas fa-file-alt"></i> Ver reporte</a>
                  <?php else: ?><span class="text-muted">—</span><?php endif ?>
                </td>
              <?php endif ?>
            </tr>
          <?php endforeach ?>
          <?php if (empty($rows)): ?><tr><td colspan="<?= max(1,count($columnasActuales)+($actions?1:0)) ?>" class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x d-block mb-2"></i>No hay registros para mostrar.</td></tr><?php endif ?>
          </tbody>
        </table>
      </div>
    </div>
  </div></section>
</div>
<?= $footer ?><?= $scripts ?><?= $fin ?>
