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
            <h1>Editar rol</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url()?>">INICIO</a></li>
              <li class="breadcrumb-item active">Editar rol</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-6">
            <div class="card">
              <!-- /.card-header -->
              <div class="card-body">
                <div class="col-sm-12">
                  <?php if($rol != []):?>
                  <h5>Editando el rol: <?=$rol['nombre']?></h5>
                  <?php else:?>
                    <div class="alert alert-danger alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                      <h5><i class="icon fas fa-ban"></i> Rol inexistente</h5>
                      Lo siento no hemos encontrado al rol solicitado.
                      <div class="text-center">
                        <a class="btn btn-secondary mb-2 mt-2" href="<?=previous_url()?>">Volver</a>
                      </div>
                    </div>
                  <?php endif;?>
              </div>
                <!-- form start -->
                       <?php if($rol != []):?>
              <form method="POST" action="<?=site_url('rol_actualizar/').$id?>" enctype="multipart/form-data">
                <?=csrf_field();?>
                <div class="card-body">
                  <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input value="<?=$rol['nombre']?>" type="text" class="form-control" name="nombre" placeholder="Insertar nombre">
                  </div>
                  <p class="text-danger"><?=session('errors.nombre')?></p>
                  <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <input value="<?=$rol['descripcion']?>" type="text" class="form-control" name="descripcion" placeholder="Insertar descripcion">
                  </div>
                  <p class="text-danger"><?=session('errors.apellidos')?></p>
                  <div class="form-group">
                    <label for="nivel_permiso">Nivel de acceso</label>
                    <input  value="<?=$rol['nivel_permiso']?>" type="number" min="0" max="100" class="form-control" name="nivel_permiso">
                  </div>
                    <p class="text-danger"><?=session('errors.nivel_permiso')?></p>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button onclick="history.back()" type="submit"  style="margin: 5px;" class="btn btn-outline-danger float-right">Cancelar</a>
                  <button type="submit" class="btn btn-primary float-right" style="margin: 5px;">Actualizar</button>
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
<div>


        <!--PRUEBA CON IFRAME
    <iframe src="/www/public/personas/personas.php" width="1060" height="768" frameborder="0"></iframe>-->
       
</div>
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