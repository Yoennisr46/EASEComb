<!DOCTYPE html>
<html lang="es">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
    <link rel="stylesheet" href="<?= base_url('misc/dist/css/custom.css') ?>">
    <link rel="stylesheet" href="<?= base_url('misc/dist/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('misc/dist/css/heroes.css') ?>">
    <link rel="stylesheet" href="<?= base_url('misc/dist/bootstrap-icons/font/bootstrap-icons.css') ?>">
    <link rel="icon" href="<?= base_url('misc/dist/img/favicons/favicon.ico') ?>">
    <link rel="stylesheet" href="<?= base_url('misc/plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('misc/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('misc/dist/css/adminlte.min.css') ?>">
    <title>Login — EASE Combustible</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<form method="POST" action="<?= site_url('acceder') ?>" class="bg-container bg-fixed">
    <?= csrf_field(); ?>
    <div class="form-container glass-fx">

        <?php if (session('login_error')): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h5><i class="icon fas fa-ban"></i> Acceso denegado</h5>
                <?= is_string(session('login_error')) && session('login_error') !== true
                    ? esc(session('login_error'))
                    : 'Usuario o contraseña incorrectos.' ?>
            </div>
        <?php endif; ?>

        <?php if (session('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h5><i class="icon fas fa-check"></i> ¡Éxito!</h5>
                <?= esc(session('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session('mensaje')): ?>
            <div class="alert alert-info alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h5><i class="icon fas fa-info"></i> Aviso</h5>
                <?= esc(session('mensaje')) ?>
            </div>
        <?php endif; ?>

        <div class="container">
            <div class="container text-center">
                <div class="text-center form-floating">
                    <img src="<?= base_url('misc/dist/img/favicons/favicon.ico') ?>"
                         style="height:100px; width:100px;" alt="EASE">
                </div>
                <h2 class="form-floating text-center">EASE Combustible</h2>
                <p class="text-light mb-4"><small>Control del consumo de combustibles</small></p>

                <div class="form-floating mb-2 input-group">
                    <i class="input-group-text fas fa-user bg-transparent text-light"></i>
                    <input type="text" name="username" id="user" required
                           value="<?= old('username') ?>"
                           class="form-control bg-transparent input-style margin-top-3"
                           placeholder="Usuario" autocomplete="OFF">
                    <label for="user" style="margin-left:2rem;">Usuario</label>
                </div>

                <div class="form-floating mb-2 input-group">
                    <i class="input-group-text bi bi-lock bg-transparent text-light"></i>
                    <input type="password" name="password" id="pass" required
                           value="<?= old('password') ?>"
                           class="form-control bg-transparent input-style margin-top-3"
                           placeholder="Contraseña" autocomplete="OFF">
                    <label for="pass" style="margin-left:2rem;">Contraseña</label>
                    <span class="input-group-text bg-transparent" onclick="Vista_form();">
                        <i class="bi bi-eye text-light" id="ver"></i>
                        <i class="bi bi-eye-slash text-light" id="ocultar" style="display:none;"></i>
                    </span>
                </div>

                <div class="text-center mt-3">
                    <button type="submit" name="login_btn"
                            class="bi bi-door-open shadow mb-2 btn btn-lg btn-outline-light">
                        Acceder
                    </button>
                </div>

                <div class="text-center mt-4">
                    <small class="text-light">
                        <i class="bi bi-info-circle"></i>
                        Sistema de control de combustible — EASE Guantánamo
                    </small>
                    <br>
                    <small class="text-light">
                        <i class="bi bi-shield-lock"></i>
                        Acceso restringido a personal autorizado
                    </small>
                </div>
            </div>
        </div>
    </div>
</form>

<script src="<?= base_url('misc/dist/js/bootstrap.min.js') ?>"></script>
<script src="<?= base_url('misc/dist/js/custom.js') ?>"></script>
<script src="<?= base_url('misc/dist/js/scrollreveal.js') ?>"></script>
<script src="<?= base_url('misc/dist/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('misc/dist/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('misc/dist/dist/js/adminlte.min.js') ?>"></script>
<script src="<?= base_url('misc/dist/plugins/sweetalert2/sweetalert2.min.js') ?>"></script>

<script>
function Vista_form() {
    var x  = document.getElementById("pass");
    var ver = document.getElementById("ver");
    var oc  = document.getElementById("ocultar");
    if (x.type === "password") {
        x.type = "text";
        ver.style.display = "none";
        oc.style.display = "inline";
    } else {
        x.type = "password";
        ver.style.display = "inline";
        oc.style.display = "none";
    }
}
</script>
</body>
</html>