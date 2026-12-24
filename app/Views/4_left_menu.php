<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="<?= base_url() ?>" class="brand-link">
    <img src="<?= base_url('img/logo-ease.jpg') ?>"
         alt="EASE-GT" class="brand-image elevation-2" style="opacity:1;width:42px;height:34px;object-fit:contain;background:#fff;border-radius:4px;padding:2px">
    <span class="brand-text font-weight-light">EASE Combustible</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <?php $fotoUsuario = session('foto') ?? 'muestra.png'; ?>
        <img src="<?= base_url('/img/personas/' . $fotoUsuario) ?>"
             class="img-circle elevation-2" alt="Usuario"
             style="height:35px;width:35px;object-fit:cover;"
             onerror="this.onerror=null; this.src='<?= base_url('/img/personas/muestra.png') ?>';">
      </div>
      <div class="info">
        <?php
          $nombreSidebar = session('name') . ' ' . (session('apellido') ?? '');
          $nombreSidebar = trim($nombreSidebar);
          if ($nombreSidebar === '') {
              $nombreSidebar = session('nombre_usuario')
                            ?? session('usuario')
                            ?? 'Bienvenido, invitado';
          }
          $rolUsuario   = session('rol') ?? session('id_rol') ?? '0';
          $nombreRol    = session('nombre_rol') ?? null;
        ?>
        <a href="#" class="d-block text-light"><?= esc($nombreSidebar) ?></a>
        <?php if ($nombreRol) : ?>
          <small class="text-muted"><?= esc($nombreRol) ?></small>
        <?php endif; ?>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column"
          data-widget="treeview" role="menu" data-accordion="false">

        <!-- ============================== DASHBOARD ============================== -->
        <li class="nav-item">
          <a href="<?= base_url('inicio') ?>" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- ============================== GESTIÓN DE FLOTA ============================== -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-truck"></i>
            <p>
              Gestión de Flota
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <?php if (in_array((string) session('rol'), ['100','90','80'], true)): ?>
              <li class="nav-item">
                <a href="<?= base_url('vehiculo_mostrar') ?>" class="nav-link">
                  <i class="nav-icon fas fa-angle-right"></i>
                  <p>Vehículos (BC-1)</p>
                </a>
              </li>
            <?php endif; ?>
            <li class="nav-item">
              <a href="<?= base_url('chofer_mostrar') ?>" class="nav-link">
                <i class="nav-icon fas fa-angle-right"></i>
                <p>Choferes</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('tarjeta_mostrar') ?>" class="nav-link">
                <i class="nav-icon fas fa-angle-right"></i>
                <p>Tarjetas magnéticas</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- ============================== OPERACIONES ============================== -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-gas-pump"></i>
            <p>
              Operaciones
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?= base_url('movimiento_mostrar') ?>" class="nav-link">
                <i class="nav-icon fas fa-angle-right"></i>
                <p>Movimientos</p>
              </a>
            </li>
            <?php if (in_array((string) session('rol'), ['90', '100'], true)): ?>
            <li class="nav-item">
              <a href="<?= base_url('movimiento_pendientes') ?>" class="nav-link">
                <i class="nav-icon fas fa-clipboard-check"></i>
                <p>Pendientes de aprobación</p>
              </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
              <a href="<?= base_url('viaje_mostrar') ?>" class="nav-link">
                <i class="nav-icon fas fa-angle-right"></i>
                <p>Viajes (BC-3/BC-4)</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- ============================== REPORTES Y CIERRES ============================== -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-chart-line"></i>
            <p>
              Reportes y Cierres
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?= base_url('cierre_mostrar') ?>" class="nav-link">
                <i class="nav-icon fas fa-angle-right"></i>
                <p>Cierres mensuales</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('reporte_mostrar') ?>" class="nav-link">
                <i class="nav-icon fas fa-angle-right"></i>
                <p>Reporte SIEN (0009-08)</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('reporte_rendimiento') ?>" class="nav-link">
                <i class="nav-icon fas fa-angle-right"></i>
                <p>Rendimiento por vehículo</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- ============================== CONFIGURACIÓN (Admin / Directores) ============================== -->
        <?php if (in_array((string) $rolUsuario, ['100', '90', '80', '1', '3', '4'], true)) : ?>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-cogs"></i>
              <p>
                Configuración
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= base_url('ueb_mostrar') ?>" class="nav-link">
                  <i class="nav-icon fas fa-angle-right"></i>
                  <p>UEB</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= base_url('precio_mostrar') ?>" class="nav-link">
                  <i class="nav-icon fas fa-angle-right"></i>
                  <p>Precios de combustible</p>
                </a>
              </li>
              <?php if (in_array((string)$rolUsuario, ['100','1'], true)): ?>
<li class="nav-item">
                <a href="<?= base_url('usuario_mostrar') ?>" class="nav-link">
                  <i class="nav-icon fas fa-angle-right"></i>
                  <p>Usuarios y roles</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= base_url('rol_mostrar') ?>" class="nav-link">
                  <i class="nav-icon fas fa-angle-right"></i>
                  <p>Administrar roles</p>
                </a>
              </li>
<?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <!-- ============================== SEGURIDAD (Admin) ============================== -->
        <?php if (in_array((string) $rolUsuario, ['100', '1'], true)) : ?>
          <li class="nav-item">
            <a href="<?= base_url('auditoria_mostrar') ?>" class="nav-link">
              <i class="nav-icon fas fa-shield-alt"></i>
              <p>Auditoría</p>
            </a>
          </li>
        <?php endif; ?>

      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>