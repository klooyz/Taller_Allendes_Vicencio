<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Malla UCEN</a>
        <div class="collapse navbar-collapse show">
            <ul class="navbar-nav me-auto">
                <?php if (($_SESSION['rol'] ?? '') === 'admin') : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="controlador.php?action=listar">Estudiantes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="controlador.php?action=agregar">Nuevo Estudiante</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="controlador.php?action=crear_usuario">Crear Usuario</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="controlador.php?action=auditoria">Auditoría</a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link" href="controlador.php?action=mi_panel">Mi Malla / Ramos</a>
                </li>
            </ul>
            <span class="navbar-text text-light me-3">
                <?php echo htmlspecialchars($_SESSION['nombre'] ?? ''); ?>
                (<b><?php echo htmlspecialchars($_SESSION['rol'] ?? ''); ?></b>)
            </span>
            <a href="controlador.php?action=logout" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
        </div>
    </div>
</nav>