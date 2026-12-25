<?= $head ?><?= $body ?><?= $topmenu ?><?= $left_menu ?><?= $control_sidebar ?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid">
    <h1><?= esc($titulo) ?></h1>
    <p class="text-muted mb-0">El consumo se calculará con la norma del vehículo y se enviará a aprobación. El saldo no se modificará hasta que lo autorice el Director Técnico, el Director o el Administrador.</p>
  </div></section>
  <section class="content"><div class="container-fluid"><div class="card"><div class="card-body">
    <?php if (session()->getFlashdata('errors')): ?>
      <div class="alert alert-danger"><ul class="mb-0"><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
    <div class="alert alert-info">
      <strong><?= esc($viaje['chapa']) ?></strong>
      <span class="badge badge-<?= $viaje['tipo_combustible'] === 'Diesel' ? 'primary' : 'warning' ?> ml-1"><?= esc($viaje['tipo_combustible'] === 'Diesel' ? 'Diésel' : 'Gasolina') ?></span>
      <div>Trayecto: <?= esc($viaje['origen']) ?> → <?= esc($viaje['destino']) ?></div>
      <div>Salida: <?= esc(date('d/m/Y H:i', strtotime($viaje['fecha_salida']))) ?></div>
      <div>Norma: <?= number_format((float) $viaje['norma_consumo'], 2) ?> <?= esc($viaje['unidad_norma']) ?></div>
      <div>Tarjeta activa: <?= esc($viaje['numero_tarjeta'] ?? 'No asignada') ?>
        <?php if ($viaje['numero_tarjeta']): ?> · Saldo: <?= number_format((float) $viaje['saldo_litros'], 2) ?> L<?php endif ?>
      </div>
    </div>
    <form method="post" action="<?= base_url('viaje_cerrar_guardar/' . (int) $viaje['id_viaje']) ?>">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="fecha_llegada">Fecha y hora de llegada *</label>
        <input class="form-control" type="datetime-local" id="fecha_llegada" name="fecha_llegada" value="<?= esc(old('fecha_llegada', $fechaLlegadaInicial)) ?>" min="<?= esc(date('Y-m-d\TH:i', strtotime($viaje['fecha_salida']))) ?>" required>
      </div>
      <div class="form-group">
        <label for="kilometros_recorridos">Kilómetros recorridos *</label>
        <input class="form-control" type="number" min="0.01" step="0.01" id="kilometros_recorridos" name="kilometros_recorridos" value="<?= esc(old('kilometros_recorridos', '')) ?>" required>
      </div>
      <div class="form-group">
        <label for="carga_transportada_t">Carga transportada (t)</label>
        <input class="form-control" type="number" min="0" step="0.01" id="carga_transportada_t" name="carga_transportada_t" value="<?= esc(old('carga_transportada_t', '0')) ?>">
      </div>
      <div class="form-group">
        <label for="observaciones">Observaciones del cierre</label>
        <textarea class="form-control" id="observaciones" name="observaciones" maxlength="1000"><?= esc(old('observaciones', '')) ?></textarea>
      </div>
      <div class="alert alert-warning">El cierre generará un movimiento de consumo en estado PENDIENTE. El descuento se realizará únicamente cuando un autorizador apruebe ese movimiento.</div>
      <button class="btn btn-success" type="submit" onclick="return confirm('¿Cerrar el viaje y enviar el consumo calculado para su aprobación?')"><i class="fas fa-check mr-1"></i> Cerrar viaje y enviar consumo a aprobación</button>
      <a class="btn btn-secondary" href="<?= base_url('viaje_mostrar') ?>">Cancelar</a>
    </form>
  </div></div></div></section>
</div>
<?= $footer ?><?= $scripts ?><?= $fin ?>
