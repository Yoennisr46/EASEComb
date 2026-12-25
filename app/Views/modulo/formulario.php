<?= $head ?><?= $body ?><?= $topmenu ?><?= $left_menu ?><?= $control_sidebar ?>
<div class="content-wrapper"><section class="content-header"><div class="container-fluid"><h1><?= esc($modo==='crear'?'Nuevo: ':'Editar: ') ?><?= esc($titulo) ?></h1></div></section>
<section class="content"><div class="container-fluid"><div class="card"><div class="card-body">
<?php if(session()->getFlashdata('errors')): ?><div class="alert alert-danger"><ul><?php foreach(session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul></div><?php endif ?>
<?php if(session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
<form method="post" action="<?= base_url($mod.($modo==='crear'?'_guardar':'_actualizar/'.(int)$registro[$config['pk']])) ?>">
<?= csrf_field() ?>
<?php foreach($config['fields'] as $name=>$field): $value=$field[1]==='password'?'':old($name,$registro[$name]??''); if($field[1]==='datetime-local' && $value) $value=str_replace(' ','T',substr((string)$value,0,16)); ?>
<div class="form-group" <?= $mod === 'movimiento' && in_array($name, ['id_chofer', 'kilometros_recorridos', 'numero_viajes', 'carga_transportada_t'], true) ? 'data-solo-consumo="true"' : '' ?>><label for="<?= esc($name) ?>"><?= esc($field[0]) ?><?= $field[2]?' *':'' ?></label>
<?php if($field[1]==='select'): $opts=is_array($field[4]??null)?$field[4]:($options[$field[4]]??[]); ?>
<select class="form-control" id="<?= esc($name) ?>" name="<?= esc($name) ?>" <?= $field[2]?'required':'' ?>><option value="">-- Seleccione --</option><?php foreach($opts as $k=>$v): $tipoOpcion = in_array($name, ['id_tarjeta','id_tarjeta_destino'], true) ? ($tarjetasInfo[(string)$k]['tipo'] ?? '') : ''; ?><option value="<?= esc((string)$k) ?>" <?= $tipoOpcion !== '' ? 'data-tipo-combustible="'.esc($tipoOpcion).'"' : '' ?> <?= (string)$value===(string)$k?'selected':'' ?>><?= esc($v) ?></option><?php endforeach ?></select>
<?php elseif($field[1]==='textarea'): ?><textarea class="form-control" id="<?= esc($name) ?>" name="<?= esc($name) ?>" maxlength="<?= (int)$field[3] ?>"><?= esc((string)$value) ?></textarea>
<?php else: ?><input class="form-control" id="<?= esc($name) ?>" name="<?= esc($name) ?>" type="<?= ($mod==='tarjeta' && $name==='numero_tarjeta')?'text':esc($field[1]) ?>" value="<?= esc((string)$value) ?>" maxlength="<?= (int)$field[3] ?>" <?= ($field[2] || ($name==='contrasena' && $modo==='crear'))?'required':'' ?> <?= ($mod==='tarjeta' && $name==='numero_tarjeta')?'inputmode="numeric" pattern="[0-9]+" title="Introduzca solo números"':'' ?> <?= $field[1]==='number'?'min="0" step="0.01"':'' ?>><?php endif ?>
</div><?php endforeach ?>
<?php if($mod==='usuario'): ?><div class="form-group"><label for="confirmar_contrasena">Confirmar contraseña</label><input class="form-control" id="confirmar_contrasena" name="confirmar_contrasena" type="password" minlength="8" maxlength="255" <?= $modo==='crear'?'required':'' ?> autocomplete="new-password"></div><?php endif ?>
<button class="btn btn-primary" type="submit">Guardar</button> <a class="btn btn-secondary" href="<?= base_url($mod.'_mostrar') ?>">Cancelar</a>
</form>
<?php if ($mod === 'movimiento'): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const tarjetaOrigen = document.getElementById('id_tarjeta');
    const tarjetaDestino = document.getElementById('id_tarjeta_destino');
    const combustible = document.getElementById('tipo_combustible');
    const tipoMovimiento = document.getElementById('id_tipo_movimiento');
    if (!form || !tarjetaOrigen || !combustible) return;

    const combustibleInfo = document.createElement('div');
    combustibleInfo.className = 'alert alert-info py-2 mt-n2';
    combustibleInfo.textContent = 'Seleccione una tarjeta para identificar el combustible.';
    combustible.parentElement.appendChild(combustibleInfo);

    const destinoInfo = document.createElement('div');
    destinoInfo.className = 'small mt-1';
    if (tarjetaDestino) tarjetaDestino.parentElement.appendChild(destinoInfo);

    function opcion(select) {
        return select && select.selectedIndex >= 0 ? select.options[select.selectedIndex] : null;
    }
    function combustibleTarjeta(select) {
        const option = opcion(select);
        return option ? (option.dataset.tipoCombustible || '') : '';
    }
    function transferenciaSeleccionada() {
        const option = opcion(tipoMovimiento);
        return !!(option && option.textContent.toLowerCase().includes('transferencia'));
    }
    function actualizarDestino() {
        if (!tarjetaDestino) return;
        const esTransferencia = transferenciaSeleccionada();
        const grupo = tarjetaDestino.closest('.form-group');
        if (grupo) grupo.hidden = !esTransferencia;
        tarjetaDestino.disabled = !esTransferencia;
        if (!esTransferencia) tarjetaDestino.value = '';
        tarjetaDestino.required = esTransferencia;

        if (!esTransferencia || !tarjetaDestino.value) {
            destinoInfo.className = 'small mt-1 text-muted';
            destinoInfo.textContent = esTransferencia ? 'Seleccione una tarjeta destino del mismo combustible.' : '';
            return;
        }

        const origenTipo = combustibleTarjeta(tarjetaOrigen);
        const destinoTipo = combustibleTarjeta(tarjetaDestino);
        if (origenTipo && destinoTipo && origenTipo !== destinoTipo) {
            destinoInfo.className = 'small mt-1 text-danger font-weight-bold';
            destinoInfo.textContent = 'No permitido: la tarjeta destino utiliza ' +
                (destinoTipo === 'Diesel' ? 'Diésel' : 'Gasolina') +
                ' y la tarjeta origen utiliza ' + (origenTipo === 'Diesel' ? 'Diésel' : 'Gasolina') + '.';
        } else {
            destinoInfo.className = 'small mt-1 text-success';
            destinoInfo.textContent = 'Combustible compatible: ' + (destinoTipo === 'Diesel' ? 'Diésel' : 'Gasolina') + '.';
        }
    }
    function actualizarCamposPorTipo() {
        const option = opcion(tipoMovimiento);
        const nombreTipo = option ? option.textContent.toLowerCase() : '';
        const esConsumo = nombreTipo.includes('consumo');
        form.querySelectorAll('[data-solo-consumo="true"]').forEach(function (grupo) {
            grupo.hidden = !esConsumo;
            const campo = grupo.querySelector('input, select, textarea');
            if (campo) {
                campo.disabled = !esConsumo;
                if (!esConsumo) campo.value = '';
            }
        });
    }

    function actualizarCombustible() {
        const tipo = combustibleTarjeta(tarjetaOrigen);
        combustible.value = tipo;
        combustibleInfo.className = tipo ? 'alert alert-info py-2 mt-n2' : 'alert alert-secondary py-2 mt-n2';
        combustibleInfo.textContent = tipo
            ? 'Combustible de la tarjeta: ' + (tipo === 'Diesel' ? 'Diésel' : 'Gasolina') +
              '. El importe se calculará con el precio vigente para este combustible.'
            : 'Seleccione una tarjeta para identificar el combustible.';
        actualizarDestino();
    }

    tarjetaOrigen.addEventListener('change', actualizarCombustible);
    if (tarjetaDestino) tarjetaDestino.addEventListener('change', actualizarDestino);
    if (tipoMovimiento) tipoMovimiento.addEventListener('change', function () {
        actualizarDestino();
        actualizarCamposPorTipo();
    });
    combustible.addEventListener('change', actualizarCombustible);

    form.addEventListener('submit', function (event) {
        const origenTipo = combustibleTarjeta(tarjetaOrigen);
        if (!origenTipo || combustible.value !== origenTipo) {
            event.preventDefault();
            window.alert('El tipo de combustible debe coincidir con el vehículo asociado a la tarjeta origen.');
            return;
        }
        if (transferenciaSeleccionada()) {
            const destinoTipo = combustibleTarjeta(tarjetaDestino);
            if (!tarjetaDestino.value || !destinoTipo || destinoTipo !== origenTipo) {
                event.preventDefault();
                window.alert('Para transferir, seleccione una tarjeta destino activa del mismo tipo de combustible.');
            }
        }
    });

    actualizarCombustible();
    actualizarCamposPorTipo();
});
</script>
<?php endif; ?>
</div></div></div></section></div><?= $footer ?><?= $scripts ?><?= $fin ?>
