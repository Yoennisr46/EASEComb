<?= $head;?>
<!-- Select2 -->
  <link rel="stylesheet" href="<?php echo base_url('misc/dist/plugins/select2/css/select2.min.css')?>">
  <link rel="stylesheet" href="<?php echo base_url('misc/dist/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')?>">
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
            <h1>Editar perfil</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url()?>">INICIO</a></li>
              <li class="breadcrumb-item active">Editar perfil</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <!-- /.card-header -->
              <div class="card-body">
                <div class="col-sm-12">
                  <?php if($persona != []):?>
                  <h5>Editando el perfil de: <?=session('name')?></h5>
                  <?php else:?>
                    <div class="alert alert-danger alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                      <h5><i class="icon fas fa-ban"></i> perfil inexistente</h5>
                      Lo siento no hemos encontrado al perfil solicitado.
                      <div class="text-center">
                        <a class="btn btn-secondary mb-2 mt-2" href="<?=previous_url()?>">Volver</a>
                      </div>
                    </div>
                  <?php endif;?>
              </div>
                <!-- form start -->
            <?php if($persona != []):?>
              <form method="POST" action="<?=site_url('perfil_actualizar/'.$id)?>" enctype="multipart/form-data">
                <?=csrf_field();?>
                <div class="card-body">
                  <div class="form-group row">
                    <div class="form-group img col-4">
                      <label for="img">Foto </label>
                      <img src="<?=base_url('/img/personas/').session('foto')?>" class="card" style="height: 200px; width: 200px;">
                    </div>
                    <div class="form-group col-8">
                      <label for="foto">Subir foto</label>
                      <div class="input-group">
                        <div class="custom-file">
                          <input type="file" class="form-control" name="foto" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                        </div>
                        <p class="text-danger"><?=session('errors.foto')?></p>
                      </div>
                    </div>
                    <div class="form-group row">
                      <div class="form-group col-4">
                        <label for="nombre">Nombre(s): </label>
                        <input type="text" class="form-control" name="nombre" value="<?=session('name')?>">
                        <p class="text-danger"><?=session('errors.nombre')?></p>
                      </div>
                      <div class="form-group col-4">
                        <label for="apellidos">Apellidos: </label>
                        <input type="text" class="form-control" name="apellidos" value="<?=session('apellido')?>">
                        <p class="text-danger"><?=session('errors.apellidos')?></p>
                      </div>
                      <div class="form-group col-4">
                        <label for="email">Correo eletrónio: </label>
                        <input type="text" class="form-control" name="email" value="<?=session('email')?>">
                        <p class="text-danger"><?=session('errors.email')?></p>
                      </div>
                    </div>
                    <div class="form-group col-4">
                      <label for="ci">Dirección paticular: </label>
                      <textarea class="form-control" name="direccion"><?=session('direccion')?></textarea>
                      <p class="text-danger"><?=session('errors.direccion')?></p>
                    </div>
                    <div class="form-group col-4">
                      <label for="telefono">Teléfono: </label>
                      <input type="text" class="form-control" name="telefono" value="<?=session('telefono')?>">
                      <p class="text-danger"><?=session('errors.telefono')?></p>
                    </div>
                    <div class="col-md-4">
                      <!-- Contraseña -->
                      <div class="form-group input-group">
                        <label for="password">Contraseña</label>
                        <div class="input-group">                                            
                          <i class="input-group-text bi bi-lock bg-transparent text-dark"></i>
                          <input class="form-control" id="password" type="password" name="contrasenna" value="<?php echo old('contrasenna') ?>" placeholder="Contraseña">
                          <span class="input-group-text bg-transparent" onclick="togglePassword('password')">
                            <i class="bi bi-eye text-dark" id="eye-password"></i>
                          </span>
                          <p class="text-danger"><?=session('errors.contrasenna')?></p>
                        </div>
                      </div>
                      <!-- Repetir Contraseña -->
                      <div class="form-group input-group">
                        <label for="confirm_password">Repetir Contraseña</label>
                        <div class="input-group"> 
                          <i class="input-group-text bi bi-lock bg-transparent text-dark"></i>
                          <input class="form-control" id="confirm_password" type="password" name="confirm_contrasenna" value="<?php echo old('confirm_contrasenna') ?>" placeholder="Repetir Contraseña">
                          <span class="input-group-text bg-transparent" onclick="togglePassword('confirm_password')">
                            <i class="bi bi-eye text-dark" id="eye-confirm_password"></i>
                          </span>
                          <p class="text-danger"><?=session('errors.confirm_contrasenna')?></p>
                        </div>
                      </div>
                    </div>
                  </div>
                    <div class="card-footer">
                      <a href="<?=site_url('perfil_mostrar/').$id?>" type="submit"  style="margin: 5px;" class="btn btn-outline-danger float-right">Cancelar</a>
                      <button type="submit" class="btn btn-primary float-right" style="margin: 5px;">Actualizar</button>
                    </div>
                 </div>
              </form>                
              <?php endif;?>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
        <!-- /.card-body -->
         <div>
        <!-- /.card-footer-->
      </div>
      <!-- /.card -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php
echo $footer;
echo $fin;
echo $scripts;
?>
<!-- Select2 -->
<script src="<?php echo base_url('misc/dist/plugins/select2/js/select2.full.min.js')?>"></script>
<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const eyeIcon = document.getElementById('eye-' + fieldId);
    
    if (field.type === "password") {
        field.type = "text";
        eyeIcon.className = "bi bi-eye-slash text-dark";
    } else {
        field.type = "password";
        eyeIcon.className = "bi bi-eye text-dark";
    }
}

<?php if(session('mensaje')): ?>
    Swal.fire({
        icon: 'success',
        title: '¡Acción realizada!',
        text: '<?= session('mensaje') ?>',
        showConfirmButton: false,
        timer: 2000
    });
<?php endif; ?>
</script>