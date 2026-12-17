
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard de BiblioTopia</h1>
                    <h4 class="text-muted">Bienvenido, <?php echo session('name') . ' ' . session('apellido') ?></h4>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url()?>">INICIO</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box bg-primary">
                    <span class="info-box-icon"><i class="fas fa-book"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Libros</span>
                        <span class="info-box-number"><?php echo $totalLibros ?? 0 ?></span>
                        <div class="progress">
                            <div class="progress-bar" style="width: 70%"></div>
                        </div>
                        <span class="progress-description">
                            <?php echo $librosDisponibles ?? 0 ?> disponibles
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box bg-success">
                    <span class="info-box-icon"><i class="fas fa-users"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Personas Registradas</span>
                        <span class="info-box-number"><?php echo $totalPersonas ?? 0 ?></span>
                        <div class="progress">
                            <div class="progress-bar" style="width: 60%"></div>
                        </div>
                        <span class="progress-description">
                            Usuarios del sistema
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box bg-warning">
                    <span class="info-box-icon"><i class="fas fa-user-edit"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Autores</span>
                        <span class="info-box-number"><?php echo $totalAutores ?? 0 ?></span>
                        <div class="progress">
                            <div class="progress-bar" style="width: 50%"></div>
                        </div>
                        <span class="progress-description">
                            Escritores registrados
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box bg-info">
                    <span class="info-box-icon"><i class="fas fa-exchange-alt"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Préstamos Activos</span>
                        <span class="info-box-number"><?php echo $librosPrestados ?? 0 ?></span>
                        <div class="progress">
                            <div class="progress-bar" style="width: 40%"></div>
                        </div>
                        <span class="progress-description">
                            Libros en circulación
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slideshow de libros destacados -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Novedades y Libros Destacados</h3>
                    </div>
                    <div class="card-body">
                        <div id="librosCarousel" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators">
                                <?php if(isset($ultimosLibros) && !empty($ultimosLibros)): ?>
                                    <?php foreach($ultimosLibros as $index => $libro): ?>
                                        <li data-target="#librosCarousel" data-slide-to="<?php echo $index ?>" 
                                            class="<?php echo $index === 0 ? 'active' : '' ?>"></li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ol>
                            
                            <div class="carousel-inner">
                                <?php if(isset($ultimosLibros) && !empty($ultimosLibros)): ?>
                                    <?php foreach($ultimosLibros as $index => $libro): ?>
                                        <div class="carousel-item <?php echo $index === 0 ? 'active' : '' ?>">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <?php if(!empty($libro['portada'])): ?>
                                                        <img src="<?php echo base_url('img/libros/' . $libro['portada']) ?>" 
                                                             class="d-block w-100 img-fluid" 
                                                             alt="<?php echo htmlspecialchars($libro['titulo']) ?>"
                                                             style="max-height: 300px; object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="text-center p-5 bg-light" style="height: 300px;">
                                                            <i class="fas fa-book fa-5x text-muted"></i>
                                                            <p class="mt-3">Sin portada disponible</p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-8">
                                                    <h3><?php echo htmlspecialchars($libro['titulo']) ?></h3>
                                                    <?php if(!empty($libro['subtitulo'])): ?>
                                                        <h5 class="text-muted"><?php echo htmlspecialchars($libro['subtitulo']) ?></h5>
                                                    <?php endif; ?>
                                                    <p><strong>Autor:</strong> ID <?php echo $libro['idautor'] ?></p>
                                                    <p><strong>Publicación:</strong> <?php echo $libro['publicacion'] ?></p>
                                                    <p><strong>Editorial:</strong> <?php echo htmlspecialchars($libro['editorial'] ?? 'No especificada') ?></p>
                                                    <p><strong>Disponibles:</strong> <?php echo $libro['cantidad_disponible'] ?> de <?php echo $libro['cantidad_total'] ?></p>
                                                    <?php if(!empty($libro['resumen'])): ?>
                                                        <p class="mt-3"><?php echo substr(htmlspecialchars($libro['resumen']), 0, 200) ?>...</p>
                                                    <?php endif; ?>
                                                    <a href="<?php echo base_url('libro_mostrar') ?>" class="btn btn-primary mt-2">
                                                        <i class="fas fa-eye"></i> Ver Detalles
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="carousel-item active">
                                        <div class="text-center p-5">
                                            <i class="fas fa-book fa-5x text-muted"></i>
                                            <h3 class="mt-3">No hay libros disponibles</h3>
                                            <p>Agrega nuevos libros al sistema</p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <a class="carousel-control-prev" href="#librosCarousel" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Anterior</span>
                            </a>
                            <a class="carousel-control-next" href="#librosCarousel" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Siguiente</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenido adicional -->
        <div class="row">
            <!-- Autores destacados -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Autores Destacados</h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="products-list product-list-in-card pl-2 pr-2">
                            <?php if(isset($autoresDestacados) && !empty($autoresDestacados)): ?>
                                <?php foreach($autoresDestacados as $autor): ?>
                                    <li class="item">
                                        <div class="product-img">
                                            <img src="<?php echo base_url('assets/img/avatar.png') ?>" 
                                                 alt="Autor" class="img-size-50">
                                        </div>
                                        <div class="product-info">
                                            <a href="javascript:void(0)" class="product-title">
                                                <?php echo htmlspecialchars($autor['nombre'] . ' ' . $autor['apellidos']) ?>
                                                <span class="badge badge-info float-right">
                                                    <?php echo $autor['cantidad_libros_publicados'] ?> libros
                                                </span>
                                            </a>
                                            <span class="product-description">
                                                <?php echo $autor['cantidad_premios'] ?> premios | 
                                                <?php echo $autor['activo'] == 1 ? 'Activo' : 'Inactivo' ?>
                                            </span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="item text-center p-3">
                                    <p class="text-muted">No hay autores destacados</p>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div class="card-footer text-center">
                        <a href="<?php echo base_url('autor_mostrar') ?>" class="btn btn-sm btn-default">
                            <i class="fas fa-list"></i> Ver Todos los Autores
                        </a>
                    </div>
                </div>
            </div>

            <!-- Actividad reciente -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Resumen del Sistema</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="small-box bg-gradient-light">
                                    <div class="inner">
                                        <h3><?php echo $totalVisitas ?? 0 ?></h3>
                                        <p>Total Visitas</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-door-open"></i>
                                    </div>
                                    <a href="<?php echo base_url('visita_mostrar') ?>" class="small-box-footer">
                                        Más info <i class="fas fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="col-6">
                                <div class="small-box bg-gradient-secondary">
                                    <div class="inner">
                                        <h3><?php echo $librosDisponibles ?? 0 ?></h3>
                                        <p>Libros Disponibles</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <a href="<?php echo base_url('libro_mostrar') ?>" class="small-box-footer">
                                        Más info <i class="fas fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="callout callout-info mt-3">
                            <h5><i class="fas fa-info-circle"></i> Información del Sistema</h5>
                            <p>
                                Sistema de Gestión de Biblioteca con 
                                <strong><?php echo $totalLibros ?? 0 ?></strong> libros catalogados y 
                                <strong><?php echo $totalPersonas ?? 0 ?></strong> personas registradas.
                            </p>
                            <p class="mb-0">
                                Última actualización: <?php echo date('d/m/Y H:i:s') ?>
                            </p>
                        </div>
                        
                        <div class="mt-3">
                            <a href="<?php echo base_url('libro_insertar') ?>" class="btn btn-success btn-block">
                                <i class="fas fa-plus"></i> Agregar Nuevo Libro
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Acciones Rápidas</h3>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-2 col-sm-4 col-6">
                                <a href="<?php echo base_url('persona_insertar') ?>" class="btn btn-app">
                                    <i class="fas fa-user-plus"></i> Nueva Persona
                                </a>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <a href="<?php echo base_url('libro_mostrar') ?>" class="btn btn-app">
                                    <i class="fas fa-book"></i> Ver Libros
                                </a>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <a href="<?php echo base_url('solicitud_mostrar') ?>" class="btn btn-app">
                                    <i class="fas fa-exchange-alt"></i> Préstamos
                                </a>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <a href="<?php echo base_url('visita_mostrar') ?>" class="btn btn-app">
                                    <i class="fas fa-history"></i> Historial
                                </a>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6">
                                <a href="<?php echo base_url('reportes') ?>" class="btn btn-app">
                                    <i class="fas fa-chart-bar"></i> Reportes
                                </a>
                            </div>
                            <?php if(session('authenticated')) :  ?>
                                <div class="col-md-2 col-sm-4 col-6">
                                    <a href="<?php echo base_url('logout_confirm') ?>" class="btn btn-app">
                                        <i class="fas fa-sign-out-alt"></i> Salir
                                    </a>
                                </div>
                            <?php endif?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<style>
.carousel-item {
    padding: 20px;
    min-height: 350px;
}
.product-list-in-card > .item {
    border-bottom: 1px solid #f4f4f4;
}
.product-list-in-card > .item:last-of-type {
    border-bottom: 0;
}
</style>

<script>
$(document).ready(function() {
    // Configuración del carousel
    $('#librosCarousel').carousel({
        interval: 5000, // 5 segundos
        pause: "hover"
    });
});
</script>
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