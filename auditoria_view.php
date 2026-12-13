<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Auditoría Académica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h2 class="mb-3">Auditoría Académica (Registros automáticos por Triggers)</h2>
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Tabla</th>
                            <th>Acción</th>
                            <th>RUT Estudiante</th>
                            <th>Detalle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($auditoria as $row) : ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                            <td><code><?php echo htmlspecialchars($row['tabla_afectada']); ?></code></td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['accion']); ?></span></td>
                            <td><?php echo htmlspecialchars($row['rut_estudiante'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['detalle']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>