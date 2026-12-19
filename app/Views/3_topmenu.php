<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="<?= base_url('inicio') ?>" class="nav-link">
        <i class="fas fa-gas-pump mr-1"></i> Inicio
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="<?= base_url('reporte_mostrar') ?>" class="nav-link">
        <i class="fas fa-file-alt mr-1"></i> Reportes SIEN
      </a>
    </li>
  </ul>

  <!-- Buscador global -->
  <form class="form-inline ml-3 position-relative" id="formBusquedaGlobal" autocomplete="off">
    <div class="input-group input-group-sm">
      <input id="busquedaGlobal" class="form-control form-control-navbar" type="search"
             placeholder="Chapa, tarjeta, chofer..." aria-label="Buscar" autocomplete="off">
      <div class="input-group-append"><button class="btn btn-navbar" type="submit"><i class="fas fa-search"></i></button></div>
    </div>
    <div id="resultadosBusqueda" class="dropdown-menu p-0" style="display:none;position:absolute;top:100%;left:0;min-width:320px;max-height:360px;overflow:auto;z-index:1100;"></div>
  </form>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">

    <?php
      // Fallback de sesión — mantiene compatibilidad con el Login del proyecto
      // original y admite las claves nuevas del proyecto combustible.
      $nombreMostrar = session('name')
                    ?? session('nombre_usuario')
                    ?? session('usuario')
                    ?? 'Invitado';
      $logueado = (bool) (session('authenticated') ?? session('id_usuario') ?? false);
      $idSesion = session('id') ?? session('id_usuario') ?? 0;
    ?>

    <?php if ($logueado) : ?>
      <!-- Notificaciones operativas (alertas de pendientes) -->
      <li class="nav-item">
        <a class="nav-link" href="<?= base_url('movimiento_pendientes') ?>" title="Movimientos pendientes">
          <i class="fas fa-bell"></i>
          <?php /* Opcional: contador dinámico desde una variable global de sesión */ ?>
        </a>
      </li>

      <!-- Mi perfil -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <span class="mb-2 mt-2 mr-2 fa fa-user"> <?= esc($nombreMostrar) ?></span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <a href="<?= base_url('perfil_mostrar/' . $idSesion) ?>" class="dropdown-item">
            <span class="mb-2 mt-2 mr-2 fa fa-user"> Mi perfil </span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="<?= base_url('perfil_editar/' . $idSesion) ?>" class="dropdown-item">
            <span class="mb-2 mt-2 mr-2 fa fa-user-edit"> Editar perfil </span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="<?= base_url('logout_confirm') ?>" class="dropdown-item">
            <span class="fas fa-lock mr-2"> Cerrar sesión </span>
          </a>
        </div>
      </li>
    <?php else : ?>
      <li class="nav-item">
        <a href="<?= base_url('login') ?>" class="nav-link">
          <i class="fas fa-sign-in-alt mr-1"></i> Iniciar sesión
        </a>
      </li>
    <?php endif; ?>

    <li class="nav-item">
      <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Pantalla completa">
        <i class="fas fa-expand-arrows-alt"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button" title="Panel lateral">
        <i class="fas fa-th-large"></i>
      </a>
    </li>
  </ul>
</nav>
<script>
document.addEventListener('DOMContentLoaded', function () {
 const input=document.getElementById('busquedaGlobal'), box=document.getElementById('resultadosBusqueda'), form=document.getElementById('formBusquedaGlobal');
 if(!input||!box||!form)return;
 let timer=null, controller=null;
 const endpoint=<?= json_encode(base_url('buscar')) ?>;
 function hide(){box.style.display='none';box.innerHTML='';}
 function render(items){
  box.innerHTML='';
  if(!items.length){const empty=document.createElement('span');empty.className='dropdown-item text-muted';empty.textContent='Sin resultados';box.appendChild(empty);}
  items.forEach(item=>{const a=document.createElement('a');a.className='dropdown-item';a.href=item.url;const title=document.createElement('strong');title.textContent=item.title;const detail=document.createElement('small');detail.className='d-block text-muted';detail.textContent=item.detail;a.append(title,detail);box.appendChild(a);});
  box.style.display='block';
 }
 input.addEventListener('input',()=>{clearTimeout(timer);const q=input.value.trim();if(q.length<2){hide();return;}timer=setTimeout(async()=>{if(controller)controller.abort();controller=new AbortController();try{const r=await fetch(endpoint+'?q='+encodeURIComponent(q),{headers:{'X-Requested-With':'XMLHttpRequest'},signal:controller.signal});if(!r.ok)throw new Error('search');const d=await r.json();render(d.results||[]);}catch(e){if(e.name!=='AbortError')hide();}},250);});
 form.addEventListener('submit',e=>{e.preventDefault();const first=box.querySelector('a');if(first)location.href=first.href;});
 document.addEventListener('click',e=>{if(!form.contains(e.target))hide();});
 input.addEventListener('keydown',e=>{if(e.key==='Escape')hide();});
});
</script>
<!-- /.navbar -->