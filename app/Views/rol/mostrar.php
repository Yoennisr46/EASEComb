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
            <h1>Roles</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url()?>">INICIO</a></li>
              <li class="breadcrumb-item active">Roles</li>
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
                            <table id="example1" class="table table-bordered table-striped table table-striped table-hover mt-2">
                              <thead>
                                <div class="mt-2 col-2"><a href="<?=site_url('rol_insertar')?>" class="btn btn-outline-primary mb-3">Registrar rol</a></div>
                                <tr>
                                  <!--<th><input class='form-check-input' type='checkbox' value='' id='flexCheckDefault'>Seleccionar</th>-->
                                  <th>Rol</th>
                                  <th>Descripción</th>
                                  <th>Nivel de acceso</th>
                                  <th>Acciones</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php foreach ($roles as $fila):?>
                                <tr>
                                  <td><?=$fila['nombre']?></td>
                                  <td><?=$fila['descripcion']?></td>
                                  <td><?=$fila['nivel_permiso']?></td>
                                  <td>
                                        <div class="col-5">
                                            <div class="row">
                                                <a class="btn btn-outline-info btn-sm btn-editar" href="<?=base_url('rol_editar/').$fila['idrol']?>" style="margin: 5px;">Editar</a>
                                            </div>
                                            <div class="row">
                                                <a class="btn btn-outline-danger btn-sm btn-eliminar" href="<?=base_url('rol_eliminar_confirm/').$fila['idrol']?>" style="margin: 5px;">Eliminar</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                    <?php endforeach;?>
                              </tbody>
                              <tfoot>
                                <tr>
                                  <!--<th scope="col"><input class='form-check-input' type='checkbox' value='' id='flexCheckDefault'></th>-->
                                  <th>Rol</th>
                                  <th>Descripción</th>
                                  <th>Nivel de acceso</th>
                                  <th>Acciones</th>
                                </tr>
                              </tfoot>
                            </table>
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