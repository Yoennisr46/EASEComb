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
            <h1>Rol-Eliminar</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url()?>">INICIO</a></li>
              <li class="breadcrumb-item active">Rol-Eliminar</li>
            </ol>
          </div>
        </div>
      </div>
    </section>
      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-12">
              <div class="card">
                <!-- MI CODIGO PERSONALIZADO VA AQUI-->
                 <div class="col-8 text-center">
                    <?php foreach ($rol as $fila):?>
                    <?php endforeach;?>
                    <h4>¿Está seguro que desea eliminar el rol: <?=$Eliminar['nombre']?>? </h4>
                    <div class="view-mode" >
                        <a href="<?=site_url('rol_eliminar/'.$id)?>" class="btn btn-outline-info btn-sm btn-editar" style="margin: 5px;">Aceptar</a>
                        <a href="<?=site_url('rol_mostrar')?>" class="btn btn-danger btn-sm btn-eliminar" style="margin: 5px;">Cancelar</a>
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