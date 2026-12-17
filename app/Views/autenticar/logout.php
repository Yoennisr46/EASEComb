<?= $head; ?>
</head>
<?= $body; ?>
<?= $topmenu; ?>
<?= $left_menu; ?>
<?= $control_sidebar; ?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-sign-out-alt text-danger mr-2"></i>Cerrar sesión</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>">INICIO</a></li>
                        <li class="breadcrumb-item active">Cerrar sesión</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <div class="card card-outline card-danger">
                        <div class="card-body text-center">
                            <i class="fas fa-question-circle fa-4x text-warning mb-3"></i>
                            <h4 class="mb-3">¿Está seguro que desea cerrar la sesión actual?</h4>
                            <p class="text-muted">
                                Usuario: <strong><?= esc(session('usuario') ?? '—') ?></strong>
                            </p>
                            <div class="mt-4">
                                <a href="<?= site_url('logout') ?>" class="btn btn-danger btn-lg mr-2">
                                    <i class="fas fa-sign-out-alt mr-1"></i> Sí, cerrar sesión
                                </a>
                                <a href="<?= previous_url() ?>" class="btn btn-outline-secondary btn-lg">
                                    <i class="fas fa-times mr-1"></i> Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?= $footer; ?>
<?= $fin; ?>
<?= $scripts; ?>