<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Biblioteca Web</title>
  <link href="dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
 <style>
    body { min-height: 100vh; display: flex; flex-direction: column; }
    .sidebar { min-height: 100vh; }
    .nav-link.active { background-color: #0d6efd; color: #fff !important; font-weight: bold; }
  </style>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">📚 Biblioteca</a>
      <form class="d-flex me-3" role="search">
        <input class="form-control me-2" type="search" placeholder="Buscar libros..." aria-label="Buscar">
        <button class="btn btn-outline-light" type="submit">Buscar</button>
      </form>
      <div class="dropdown">
        <a class="btn btn-outline-light dropdown-toggle" href="#" id="userMenu" data-bs-toggle="dropdown">
          👤 Yoennis
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="#">Perfil</a></li>
          <li><a class="dropdown-item" href="#">Configuración</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="#">Cerrar sesión</a></li>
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
            <li class="nav-item"><a class="nav-link active" href="#" onclick="mostrarContenido('inicio', this)">🏠 Inicio</a></li>
            <li class="nav-item"><a class="nav-link" href="#" onclick="mostrarContenido('catalogo', this)">📖 Catálogo</a></li>
            <li class="nav-item"><a class="nav-link" href="#" onclick="mostrarContenido('catalogo', this)"><img src="dist/img/avatar.png" style="height: 15px; width: 15px;"> Personas</a></li>
            <li class="nav-item"><a class="nav-link" href="#" onclick="mostrarContenido('usuarios', this)">👥 Usuarios</a></li>
            <li class="nav-item"><a class="nav-link" href="#" onclick="mostrarContenido('prestamos', this)">📑 Préstamos</a></li>
            <li class="nav-item"><a class="nav-link" href="#" onclick="mostrarContenido('admin', this)">⚙️ Administración</a></li>
          </ul>
        </div>
      </nav>

      <!-- Contenido dinámico -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div id="contenido" class="p-4 bg-white shadow rounded">
          <!-- Aquí se cargará el contenido -->
        </div>
      </main>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-light py-3 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
      <span>© 2025 Biblioteca Web - Todos los derechos reservados</span>
      <ul class="nav">
        <li class="nav-item"><a href="#" class="nav-link text-light px-2">Acerca de</a></li>
        <li class="nav-item"><a href="#" class="nav-link text-light px-2">Contacto</a></li>
        <li class="nav-item"><a href="#" class="nav-link text-light px-2">Ayuda</a></li>
      </ul>
    </div>
  </footer>

  <!-- Bootstrap JS + Script -->
  <script src="dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function mostrarContenido(seccion, link) {
      // Quitar active de todos
      document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
      link.classList.add('active');

      let contenido = document.getElementById('contenido');
      let url = "";

      switch(seccion){
        case 'inicio': url = "http://localhost/www/public/persona_mostrar"; break;
          case 'catalogo': url = "http://192.254.0.249/overview.do?selectedTab=Home&fromLogin=true"; break;
      }

      fetch(url)
      .then(res => res.text())
      .then(html => contenido.innerHTML = html)
      .catch(err => contenido.innerHTML = "<p class='text-danger'>Error al cargar la página.</p>");

      // Cargar contenido externo
      /*fetch(seccion + ".php")
        .then(res => res.text())
        .then(html => {
          document.getElementById('contenido').innerHTML = html;
        })
        .catch(err => {
          document.getElementById('contenido').innerHTML = "<p class='text-danger'>Error al cargar la página.</p>";
        });*/
    }

    // Cargar inicio por defecto
    window.onload = () => mostrarContenido('inicio', document.querySelector('.nav-link.active'));
  </script>
</body>
</html>
