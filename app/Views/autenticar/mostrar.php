<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — EASE Combustible</title>

    <link rel="icon" href="<?= base_url('favicon.ico') ?>">
    <link rel="stylesheet" href="<?= base_url('dist/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('dist/css/custom.css') ?>">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .bg-container {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(12, 25, 41, 0.88), rgba(15, 45, 75, 0.82)),
                        url('<?= base_url('img/login-fondo.jpg') ?>') center center / cover no-repeat fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .glass-fx {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 18px;
            padding: 2.4rem 2rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .login-logo {
            max-height: 85px;
            max-width: 240px;
            background: #ffffff;
            border-radius: 10px;
            padding: 6px 10px;
            object-fit: contain;
        }

        h2 {
            color: #f1f5f9;
            font-weight: 600;
            margin-top: 0.8rem;
            margin-bottom: 0.25rem;
            letter-spacing: 0.3px;
        }

        .subtitle {
            color: rgba(226, 232, 240, 0.85);
            font-size: 0.9rem;
            margin-bottom: 1.8rem;
        }

        .form-label {
            color: #e2e8f0;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 0.35rem;
        }

        .input-group-text {
            background: rgba(255, 255, 255, 0.1) !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            color: #bae6fd !important;
        }

        .input-style {
            background: rgba(255, 255, 255, 0.1) !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            color: #f8fafc !important;
        }

        .input-style::placeholder {
            color: rgba(226, 232, 240, 0.55);
        }

        .input-style:focus {
            background: rgba(255, 255, 255, 0.15) !important;
            border-color: #38bdf8 !important;
            box-shadow: 0 0 0 0.2rem rgba(56, 189, 248, 0.25);
            color: #fff !important;
        }

        .toggle-pass {
            cursor: pointer;
            user-select: none;
        }

        .btn-login {
            background: transparent;
            border: 1.5px solid rgba(255, 255, 255, 0.7);
            color: #f8fafc;
            font-weight: 500;
            padding: 0.65rem 2.2rem;
            transition: all 0.25s ease;
        }

        .btn-login:hover {
            background: #0ea5e9;
            border-color: #0ea5e9;
            color: #fff;
            transform: translateY(-1px);
        }

        .footer-text {
            color: rgba(226, 232, 240, 0.75);
            font-size: 0.8rem;
            line-height: 1.5;
        }

        .alert {
            border-radius: 10px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<form method="POST" action="<?= site_url('acceder') ?>" class="bg-container" autocomplete="off">
    <?= csrf_field(); ?>

    <div class="glass-fx">

        <?php if (session('login_error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="fas fa-ban me-1"></i> Acceso denegado</strong><br>
                <?= is_string(session('login_error'))
                    ? esc(session('login_error'))
                    : 'Usuario o contraseña incorrectos.' ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <?php if (session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong><i class="fas fa-check me-1"></i> ¡Éxito!</strong><br>
                <?= esc(session('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <?php if (session('mensaje')): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong><i class="fas fa-info-circle me-1"></i> Aviso</strong><br>
                <?= esc(session('mensaje')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <div class="text-center">
            <img src="<?= base_url('img/logo-ease.jpg') ?>" class="login-logo" alt="EASE">
            <h2>EASE Combustible</h2>
            <p class="subtitle">Control del consumo de combustibles</p>
        </div>

        <div class="mb-3">
            <label for="user" class="form-label">Usuario</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text"
                       name="username"
                       id="user"
                       required
                       autofocus
                       value="<?= esc(old('username') ?? '') ?>"
                       class="form-control input-style"
                       placeholder="Usuario"
                       autocomplete="off">
            </div>
        </div>

        <div class="mb-4">
            <label for="pass" class="form-label">Contraseña</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password"
                       name="password"
                       id="pass"
                       required
                       class="form-control input-style"
                       placeholder="Contraseña"
                       autocomplete="off">
                <span class="input-group-text toggle-pass" id="toggle-pass" title="Mostrar/ocultar contraseña">
                    <i class="fas fa-eye" id="ver"></i>
                    <i class="fas fa-eye-slash" id="ocultar" style="display:none;"></i>
                </span>
            </div>
        </div>

        <div class="text-center">
            <button type="submit" name="login_btn" class="btn btn-login btn-lg shadow-sm">
                <i class="fas fa-door-open me-2"></i> Acceder
            </button>
        </div>

        <div class="text-center mt-4 footer-text">
            <div><i class="fas fa-info-circle me-1"></i> Sistema de control de combustible — EASE Guantánamo</div>
            <div class="mt-1"><i class="fas fa-shield-alt me-1"></i> Acceso restringido a personal autorizado</div>
        </div>

    </div>
</form>

<script src="<?= base_url('dist/js/bootstrap.bundle.min.js') ?>"></script>
<script>
document.getElementById('toggle-pass').addEventListener('click', function () {
    const input = document.getElementById('pass');
    const ver   = document.getElementById('ver');
    const oc    = document.getElementById('ocultar');

    if (input.type === 'password') {
        input.type = 'text';
        ver.style.display = 'none';
        oc.style.display = 'inline';
    } else {
        input.type = 'password';
        ver.style.display = 'inline';
        oc.style.display = 'none';
    }
});
</script>
</body>
</html>