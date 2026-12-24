<?= $head ?><?= $body ?><?= $topmenu ?><?= $left_menu ?><?= $control_sidebar ?>
<div class="content-wrapper">
  <section class="content-header"><div class="container-fluid"><h1><?= esc($titulo) ?></h1></div></section>
  <section class="content"><div class="container-fluid">
    <div class="card"><div class="card-body">
      <?php if (session()->getFlashdata('errors')): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul></div><?php endif ?>
      <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
      <div class="alert alert-info">
        <strong>Tarjeta:</strong> <?= esc($tarjeta['numero_tarjeta']) ?><br>
        <strong>Vehículo:</strong> <?= esc($tarjeta['chapa'] ?? '—') ?><br>
        <strong>Combustible:</strong> <?= esc(($tarjeta['tipo_combustible'] ?? '') === 'Diesel' ? 'Diésel' : ($tarjeta['tipo_combustible'] ?? '—')) ?><br>
        <strong>UEB:</strong> <?= esc($tarjeta['nombre_ueb']) ?>
      </div>
      <p>La solicitud será enviada al Director. La tarjeta seguirá vinculada y operativa hasta que el Director la apruebe.</p>
      <form method="post" action="<?= base_url('tarjeta_desvincular_solicitar/' . (int) $tarjeta['id_tarjeta']) ?>">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="motivo">Motivo de la desvinculación *</label>
          <select class="form-control" id="motivo" name="motivo" required>
            <option value="">-- Seleccione --</option>
            <option value="VENCIMIENTO" <?= old('motivo')==='VENCIMIENTO'?'selected':'' ?>>Vencimiento</option>
            <option value="EXTRAVIO" <?= old('motivo')==='EXTRAVIO'?'selected':'' ?>>Extravío</option>
            <option value="DECISION_EMPRESA" <?= old('motivo')==='DECISION_EMPRESA'?'selected':'' ?>>Decisión de la empresa</option>
            <option value="OTRO" <?= old('motivo')==='OTRO'?'selected':'' ?>>Otro</option>
          </select>
        </div>
        <div class="form-group">
          <label for="detalle">Justificación *</label>
          <textarea class="form-control" id="detalle" name="detalle" rows="4" maxlength="1000" required><?= esc(old('detalle','')) ?></textarea>
        </div>
        <button class="btn btn-warning" type="submit" onclick="return confirm('¿Enviar esta solicitud al Director?')"><i class="fas fa-paper-plane mr-1"></i> Enviar solicitud</button>
        <a class="btn btn-secondary" href="<?= base_url('tarjeta_mostrar') ?>">Cancelar</a>
      </form>
    </div></div>
  </div></section>
</div>
<?= $footer ?><?= $scripts ?><?= $fin ?>
