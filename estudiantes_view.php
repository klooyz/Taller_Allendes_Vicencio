<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Estudiantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Lista de Estudiantes</h2>
            <a href="controlador.php?action=agregar" class="btn btn-primary">+ Agregar Estudiante</a>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Foto</th>
                            <th>RUT</th>
                            <th>Nombre Completo</th>
                            <th>Correo</th>
                            <th>Jornada</th>
                            <th>Sexo</th>
                            <th>Edad</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($estudiantes as $est) : ?>
                        <tr>
                            <td>
                                <?php if (!empty($est['foto']) && file_exists($est['foto'])) : ?>
                                    <img src="<?php echo htmlspecialchars($est['foto']); ?>" width="45" height="45" class="rounded-circle object-fit-cover">
                                <?php else : ?>
                                    <span class="badge bg-secondary">Sin foto</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($est['rut']); ?></td>
                            <td><?php echo htmlspecialchars($est['nombre'] . ' ' . $est['apellido_paterno'] . ' ' . $est['apellido_materno']); ?></td>
                            <td><?php echo htmlspecialchars($est['correo']); ?></td>
                            <td><?php echo htmlspecialchars($est['tipo_jornada']); ?></td>
                            <td><?php echo htmlspecialchars($est['sexo']); ?></td>
                            <td><?php echo htmlspecialchars($est['edad']); ?></td>
                            <td>
                                <a href="controlador.php?action=editar&rut=<?php echo urlencode($est['rut']); ?>" class="btn btn-warning btn-sm">Modificar</a>
                                <a href="controlador.php?action=eliminar&rut=<?php echo urlencode($est['rut']); ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Seguro que deseas eliminar este estudiante?');">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>