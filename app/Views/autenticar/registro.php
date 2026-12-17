<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Registro de Nuevo Usuario</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url()?>">INICIO</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url('login')?>">Login</a></li>
                        <li class="breadcrumb-item active">Registro</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Formulario de Registro</h3>
                        </div>
                        
                        <?php if (session('errors')): ?>
                            <div class="alert alert-danger m-3">
                                <h5><i class="icon fas fa-ban"></i> Errores de validación</h5>
                                <ul>
                                    <?php foreach (session('errors') as $error): ?>
                                        <li><?php echo $error ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (session('error')): ?>
                            <div class="alert alert-danger m-3">
                                <h5><i class="icon fas fa-ban"></i> Error</h5>
                                <?php echo session('error'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="<?php echo base_url('registrar') ?>">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nombre">Nombre *</label>
                                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                                   value="<?php echo old('nombre') ?>" required 
                                                   placeholder="Ingrese su nombre">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="apellidos">Apellidos *</label>
                                            <input type="text" class="form-control" id="apellidos" name="apellidos" 
                                                   value="<?php echo old('apellidos') ?>" required
                                                   placeholder="Ingrese sus apellidos">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ci">Carnet de Identidad *</label>
                                            <input type="text" class="form-control" id="ci" name="ci" 
                                                   value="<?php echo old('ci') ?>" required
                                                   placeholder="Ej: 05050511034">
                                            <small class="form-text text-muted">Debe ser único en el sistema</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email *</label>
                                            <input type="email" class="form-control" id="email" name="email" 
                                                   value="<?php echo old('email') ?>" required
                                                   placeholder="ejemplo@dominio.com">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="direccion">Dirección</label>
                                    <input type="text" class="form-control" id="direccion" name="direccion" 
                                           value="<?php echo old('direccion') ?>"
                                           placeholder="Ingrese su dirección">
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="telefono">Teléfono</label>
                                            <input type="text" class="form-control" id="telefono" name="telefono" 
                                                   value="<?php echo old('telefono') ?>"
                                                   placeholder="Ej: +5353123456">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="idtipo_persona">Tipo de Persona *</label>
                                            <select class="form-control form-select" id="idtipo_persona" name="idtipo_persona" required>
                                                <option value="">Seleccione un tipo...</option>
                                                <?php foreach ($tiposPersona as $tipo): ?>
                                                    <option value="<?php echo $tipo['idtipo_persona'] ?>" 
                                                        <?php echo old('idtipo_persona') == $tipo['idtipo_persona'] ? 'selected' : '' ?>>
                                                        <?php echo $tipo['tipo'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <hr>
                                <h5>Datos de acceso</h5>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Nombre de Usuario *</label>
                                            <input type="text" class="form-control" id="username" name="username" 
                                                   value="<?php echo old('username') ?>" required
                                                   placeholder="usuario">
                                            <small class="form-text text-muted">Será tu nombre para iniciar sesión</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                       <!-- Contraseña -->
                                        <label for="password">Contraseña *</label>
                                        <div class="form-group input-group">                                            
                                            <i class="input-group-text bi bi-lock bg-transparent text-dark"></i>
                                            <input class="form-control" id="password" type="password" name="contrasenna" value="<?php echo old('contrasenna') ?>" placeholder="Contraseña" required>
                                            <span class="input-group-text bg-transparent" onclick="togglePassword('password')">
                                                <i class="bi bi-eye text-dark" id="eye-password"></i>
                                            </span>
                                        </div>

                                        <!-- Repetir Contraseña -->
                                        <label for="confirm_password">Repetir Contraseña *</label>
                                        <div class="form-group input-group">
                                            <i class="input-group-text bi bi-lock bg-transparent text-dark"></i>
                                            <input class="form-control" id="confirm_password" type="password" name="confirmar_contrasenna" value="<?php echo old('confirmar_contrasenna') ?>" placeholder="Repetir Contraseña" required>
                                            <span class="input-group-text bg-transparent" onclick="togglePassword('confirm_password')">
                                                <i class="bi bi-eye text-dark" id="eye-confirm_password"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="alert alert-info">
                                        <h6><i class="icon fas fa-info"></i> Información importante</h6>
                                        <ul class="mb-0">
                                            <li>Los campos marcados con * son obligatorios</li>
                                            <li>Tu rol por defecto será "Consultor" (puedes solicitar préstamos de libros)</li>
                                            <li>Puedes actualizar tu información después en tu perfil</li>
                                        </ul>
                                    </div>    
                                </div>
                            </div>
                            
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-user-plus"></i> Registrarse
                                </button>
                                <a href="<?php echo base_url('login') ?>" class="btn btn-default">
                                    <i class="fas fa-sign-in-alt"></i> Volver al Login
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Script para mostrar/ocultar contraseña -->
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