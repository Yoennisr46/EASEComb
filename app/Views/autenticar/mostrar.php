<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — EASE Combustible</title>
    <link rel="icon" href="<?= base_url('img/logo-ease.jpg') ?>">
    <link rel="stylesheet" href="<?= base_url('dist/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('dist/css/custom.css') ?>">
</head>
<body>

<form method="POST" action="<?= site_url('acceder') ?>" class="bg-container bg-fixed" autocomplete="off">
    <?= csrf_field(); ?>
    <div class="form-container glass-effect">

        <?php if (session('login_error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h6 class="alert-heading mb-1"><i class="fas fa-ban"></i> Acceso denegado</h6>
                <?= is_string(session('login_error'))
                    ? esc(session('login_error'))
                    : 'Usuario o contraseña incorrectos.' ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <?php if (session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <h6 class="alert-heading mb-1"><i class="fas fa-check"></i> ¡Éxito!</h6>
                <?= esc(session('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <?php if (session('mensaje')): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <h6 class="alert-heading mb-1"><i class="fas fa-info-circle"></i> Aviso</h6>
                <?= esc(session('mensaje')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <div class="container text-center">
            <img src="<?= base_url('img/logo-ease.jpg') ?>" class="login-logo mb-2" alt="EASE">
            <h2>EASE Combustible</h2>
            <p class="text-light mb-4"><small>Control del consumo de combustibles</small></p>

            <label for="user" class="form-label">Usuario</label>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" name="username" id="user" required autofocus
                       value="<?= esc(old('username') ?? '') ?>"
                       class="form-control input-style" placeholder="Usuario" autocomplete="off">
            </div>

            <label for="pass" class="form-label">Contraseña</label>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" id="pass" required
                       class="form-control input-style" placeholder="Contraseña" autocomplete="off">
                <span class="input-group-text toggle-pass" id="toggle-pass" role="button" title="Mostrar/ocultar contraseña">
                    <i class="fas fa-eye" id="ver"></i>
                    <i class="fas fa-eye-slash" id="ocultar" style="display:none;"></i>
                </span>
            </div>

            <div class="text-center mt-3">
                <button type="submit" name="login_btn" class="shadow mb-2 btn btn-lg btn-outline-light">
                    <i class="fas fa-door-open"></i> Acceder
                </button>
            </div>

            <div class="text-center mt-4">
                <small class="text-light"><i class="fas fa-info-circle"></i> Sistema de control de combustible — EASE Guantánamo</small><br>
                <small class="text-light"><i class="fas fa-shield-alt"></i> Acceso restringido a personal autorizado</small>
            </div>
        </div>
    </div>
</form>

<script src="<?= base_url('dist/js/bootstrap.bundle.min.js') ?>"></script>
<script>
function Vista_form() {
    var x = document.getElementById('pass');
    var ver = document.getElementById('ver');
    var oc = document.getElementById('ocultar');
    var visible = x.type === 'password';
    x.type = visible ? 'text' : 'password';
    ver.style.display = visible ? 'none' : 'inline';
    oc.style.display = visible ? 'inline' : 'none';
}
document.getElementById('toggle-pass').addEventListener('click', Vista_form);
</script>
</body>
</html>
