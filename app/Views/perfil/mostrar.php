<?= $head;?>
</head>
<?= $body;?>
<?= $topmenu;?>
<?= $left_menu;?>
<?= $control_sidebar;?>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Perfil personal de <?=session('name')?></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url()?>">INICIO</a></li>
              <li class="breadcrumb-item active">Perfil personal de <?=session('name')?></li>
            </ol>
          </div>
        </div>
      </div>
    </section>
      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card col-md-6">
                <!-- MI CODIGO PERSONALIZADO VA AQUI-->
                  <div class="card-body">
                    <div class="form-group img row">
                      <label for="img">Foto </label>
                      <img src="<?=base_url('/img/personas/').session('foto')?>" class="img" style="height: 40%; width: 40%;">
                    </div>
                    <div class="form-group row">
                      <div class="form-group col-6">
                        <label for="nombre">Nombre(s) y apellidos: </label>
                        <p class="container-fluid form-text"><?=session('name').' '.session('apellido')?></p>
                      </div>
                      <div class="form-group col-6">
                        <label for="ci">Canet de identidad: </label>
                        <p class="container-fluid form-text"><?=session('ci')?></p>
                      </div>
                    </div>
                    <div class="form-group row">
                      <div class="form-group col-6">
                        <label for="email">Correo eletrónio: </label>
                        <p class="container-fluid form-text"><?=session('email')?></p>
                      </div>
                      <div class="form-group col-6">
                        <label for="ci">Dirección paticular: </label>
                        <p class="container-fluid form-text"><?=session('direccion')?></p>
                      </div>
                    </div>
                    <div class="form-group row">
                      <div class="form-group col-6">
                        <label for="telefono">Teléfono: </label>
                        <p class="container-fluid form-text"><?=session('telefono')?></p>
                      </div>
                      <div class="form-group col-6">
                        <label for="usuario">usuario: </label>
                        <p class="container-fluid form-text"><?=session('usuario')?></p>
                      </div>
                    </div>
                    <a href="<?=site_url('perfil_editar/').session('id')?>" class="btn btn-outline-primary">Editar</a>
                 </div>
                <!-- MI CODIGO PERSONALIZADO VA HASTA AQUI-->
              </div>
            </div>
          </div>
        </div>
      </section>       
  </div>
<?php
echo $footer;
echo $fin;
echo $scripts;
?>
<?php if(session('mensaje')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Acción realizada!',
            text: '<?= session('mensaje') ?>',
            showConfirmButton: false,
            timer: 2000
        });
    </script>
<?php endif; ?>
