<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EASE Combustible - Inicio</title>

  <!-- Bootstrap CSS -->
  <link href="misc/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

  <!-- SweetAlert2 CSS -->
  <link rel="stylesheet" href="misc/dist/css/sweetalert2.min.css">

  <style>
    body { min-height: 100vh; display: flex; flex-direction: column; }
    .sidebar { min-height: 100vh; }
    .nav-link.active { background-color: #0d6efd; color: #fff !important; font-weight: bold; }
    .sidebar .nav-section {
      font-size: .72rem; text-transform: uppercase; color: #6c757d;
      padding: .75rem 1rem .25rem; letter-spacing: .05em; font-weight: 600;
    }
    .foto-persona { object-fit: cover; border-radius: 4px; }
  </style>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="<?= base_url() ?>">⛽ EASE Combustible</a>
      <form class="d-flex me-3" role="search" onsubmit="return false;">
        <input id="busquedaGlobal" class="form-control me-2" type="search"
               placeholder="Buscar chapa, tarjeta, chofer..." aria-label="Buscar">
        <button class="btn btn-outline-light" type="button">Buscar</button>
      </form>
      <div class="dropdown">
        <a class="btn btn-outline-light dropdown-toggle" href="#" id="userMenu" data-bs-toggle="dropdown">
          👤 <?= isset($_SESSION['nombre_usuario']) ? htmlspecialchars($_SESSION['nombre_usuario']) : 'Usuario' ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?= base_url('perfil') ?>">Mi perfil</a></li>
          <li><a class="dropdown-item" href="<?= base_url('perfil/cambiar_clave') ?>">Cambiar contraseña</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>">Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Layout con sidebar -->
  <div class="container-fluid flex-grow-1">
    <div class="row">
      <!-- Sidebar -->
      <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar border-end">
        <div class="position-sticky pt-3">
          <ul class="nav flex-column">

            <li class="nav-item">
              <a class="nav-link active" href="#" data-seccion="inicio">🏠 Inicio</a>
            </li>

            <!-- GESTIÓN DE FLOTA -->
            <li class="nav-section">Gestión de flota</li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="vehiculos">🚚 Vehículos (BC-1)</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="choferes">👨‍✈️ Choferes</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="tarjetas">💳 Tarjetas</a></li>

            <!-- OPERACIONES -->
            <li class="nav-section">Operaciones</li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="movimientos">⛽ Movimientos</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="viajes">🛣️ Viajes (BC-3/BC-4)</a></li>

            <!-- REPORTES -->
            <li class="nav-section">Reportes y cierres</li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="reportes">📊 Reportes SIEN (0009-08)</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="cierres">📅 Cierres mensuales</a></li>

            <!-- CONFIGURACIÓN -->
            <li class="nav-section">Configuración</li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="ueb">🏢 UEB</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="precios">💰 Precios de combustible</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="usuarios">👤 Usuarios y roles</a></li>

            <!-- SEGURIDAD -->
            <li class="nav-section">Seguridad</li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="auditoria">📋 Auditoría</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-seccion="admin">⚙️ Administración</a></li>

          </ul>
        </div>
      </nav>

      <!-- Contenido dinámico -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div id="contenido" class="p-4 bg-white shadow rounded">
          <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted">Cargando panel...</p>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-light py-3 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
      <span>© 2027 EASE Guantánamo — Sistema de control de combustible</span>
      <ul class="nav">
        <li class="nav-item"><a href="#" class="nav-link text-light px-2">Acerca de</a></li>
        <li class="nav-item"><a href="#" class="nav-link text-light px-2">Soporte</a></li>
        <li class="nav-item"><a href="#" class="nav-link text-light px-2">Ayuda</a></li>
      </ul>
    </div>
  </footer>

  <!-- Scripts globales -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="misc/dist/js/bootstrap.bundle.min.js"></script>
  <script src="plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="misc/dist/js/sweetalert2.all.min.js"></script>

  <script>
    /* ================================================================
       BASE URL y MAPA DE SECCIONES → CONTROLADORES DE CODEIGNITER
       ================================================================ */
    const siteUrlBase = "<?= base_url() ?>";

    const mapaSecciones = {
      inicio:       'dashboard',
      vehiculos:    'vehiculo_mostrar',
      choferes:     'chofer_mostrar',
      tarjetas:     'tarjeta_mostrar',
      movimientos:  'movimiento_mostrar',
      viajes:       'viaje_mostrar',
      reportes:     'reporte_mostrar',
      cierres:      'cierre_mostrar',
      ueb:          'ueb_mostrar',
      precios:      'precio_mostrar',
      usuarios:     'usuario_mostrar',
      auditoria:    'auditoria_mostrar',
      admin:        'admin_mostrar'
    };

    /* ================================================================
       CARGA DINÁMICA DE CONTENIDO
       ================================================================ */
    function mostrarContenido(seccion, link) {
      document.querySelectorAll('.sidebar .nav-link').forEach(el => el.classList.remove('active'));
      if (link) link.classList.add('active');

      const contenido = document.getElementById('contenido');
      const ruta = mapaSecciones[seccion];
      if (!ruta) {
        contenido.innerHTML = "<p class='text-danger'>Sección desconocida.</p>";
        return;
      }

      contenido.innerHTML = `
        <div class="text-center py-5">
          <div class="spinner-border text-primary" role="status"></div>
          <p class="mt-2 text-muted">Cargando...</p>
        </div>`;

      fetch(siteUrlBase + ruta, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(res => {
          if (!res.ok) throw new Error('HTTP ' + res.status);
          return res.text();
        })
        .then(html => {
          contenido.innerHTML = html;
          /* Inicialización automática de todas las tablas con clase .tabla-datos */
          contenido.querySelectorAll('.tabla-datos').forEach(tbl => {
            if (tbl.id) initDataTable('#' + tbl.id);
          });
        })
        .catch(err => {
          console.error('[EASE] Error al cargar sección:', err);
          contenido.innerHTML = `
            <div class="alert alert-danger">
              <strong>Error al cargar la sección.</strong> Verifique la conexión y el controlador <code>${ruta}</code>.
            </div>`;
        });
    }

    /* ================================================================
       DATATABLES GENÉRICO (antes: initPersonasTable)
       ================================================================ */
    function initDataTable(selector) {
      if (!selector || !document.querySelector(selector)) return null;
      if ($.fn.DataTable.isDataTable(selector)) {
        $(selector).DataTable().destroy();
      }
      return $(selector).DataTable({
        pageLength: 10,
        responsive: true,
        autoWidth: false,
        language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" }
      });
    }

    /* ================================================================
       DELEGACIÓN GLOBAL DE BOTONES DE ACCIÓN
       Cualquier HTML cargado con <button class="btn-eliminar"
       data-id="X" data-tipo="vehiculo" data-accion="desactivar">
       será gestionado por esta función.
       ================================================================ */
    document.getElementById('contenido').addEventListener('click', function (e) {
      const btn = e.target.closest('.btn-eliminar');
      if (btn) {
        e.preventDefault();
        confirmarAccion(
          btn.dataset.tipo   || 'registro',
          btn.dataset.id,
          btn.dataset.accion || 'eliminar'
        );
      }
    });

    /* ================================================================
       CONFIRMACIÓN GENÉRICA (eliminar / desactivar)
       ================================================================ */
    function confirmarAccion(tipo, id, accion) {
      const esDesactivar = accion === 'desactivar';
      const verbo = esDesactivar ? 'desactivar' : 'eliminar';
      const aviso = esDesactivar
        ? 'El registro quedará inactivo pero se conservará para reportes históricos.'
        : 'Esta acción es irreversible y puede afectar reportes históricos.';

      Swal.fire({
        title: '¿Está seguro?',
        text: `${aviso} Se va a ${verbo} el registro seleccionado.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: `Sí, ${verbo}`,
        cancelButtonText: 'Cancelar'
      }).then(result => {
        if (!result.isConfirmed) return;

        const url = `${siteUrlBase}${tipo}_${accion}/${id}`;
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
          .then(res => res.json())
          .then(resp => {
            if (resp && resp.success) {
              Swal.fire({
                icon: 'success',
                title: '¡Listo!',
                text: resp.message || `Registro ${verbo}do correctamente`,
                timer: 1500,
                showConfirmButton: false
              });
              /* Quitar la fila del DOM si existe */
              const fila = document.getElementById('fila-' + id);
              if (fila) fila.remove();
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: (resp && resp.message) || 'No se pudo completar la operación'
              });
            }
          })
          .catch(err => {
            console.error('[EASE] Error de red:', err);
            Swal.fire({
              icon: 'error',
              title: 'Error de red',
              text: 'No se pudo contactar al servidor.'
            });
          });
      });
    }

    /* ================================================================
       ENLACE DEL SIDEBAR + CARGA INICIAL
       ================================================================ */
    document.querySelectorAll('.sidebar .nav-link[data-seccion]').forEach(link => {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        mostrarContenido(this.dataset.seccion, this);
      });
    });

    window.addEventListener('DOMContentLoaded', function () {
      const linkInicio = document.querySelector('.sidebar .nav-link[data-seccion="inicio"]');
      mostrarContenido('inicio', linkInicio);
    });
  </script>
</body>
</html>