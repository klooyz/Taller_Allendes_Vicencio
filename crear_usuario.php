<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear / Actualizar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container" style="max-width: 550px;">
        <div class="card shadow-sm p-4">
            <h3 class="mb-3">Asignar Credenciales de Acceso</h3>

            <?php if (!empty($mensaje)) : ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($mensaje); ?></div>
            <?php endif; ?>

            <form action="controlador.php?action=guardar_usuario" method="POST">
                <div class="mb-3">
                    <label class="form-label">Estudiante registrado</label>
                    <select name="rut_estudiante" class="form-select" required>
                        <option value="">Seleccione un estudiante...</option>
                        <?php foreach ($estudiantes as $est) : ?>
                            <option value="<?php echo htmlspecialchars($est['rut']); ?>">
                                <?php echo htmlspecialchars($est['rut'] . ' - ' . $est['nombre'] . ' ' . $est['apellido_paterno']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Rol</label>
                    <select name="rol" class="form-select" required>
                        <option value="estudiante">Estudiante</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="activo" value="1" id="activo" checked>
                    <label class="form-check-label" for="activo">Usuario activo</label>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                    <a href="controlador.php?action=listar" class="btn btn-secondary">Volver</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>