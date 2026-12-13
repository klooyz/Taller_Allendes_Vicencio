<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container" style="max-width: 650px;">
        <div class="card shadow-sm p-4">
            <h3 class="mb-3">Agregar Estudiante</h3>
            <form action="controlador.php?action=insertar" method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">RUT</label>
                        <input type="text" name="rut" class="form-control" placeholder="Ej: 21123456-7" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Edad</label>
                        <input type="number" name="edad" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Apellido Paterno</label>
                        <input type="text" name="apellido_paterno" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Apellido Materno</label>
                        <input type="text" name="apellido_materno" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label d-block">Tipo de Jornada</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipo_jornada" value="Diurno" checked>
                            <label class="form-check-label">Diurno</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipo_jornada" value="Vespertino">
                            <label class="form-check-label">Vespertino</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sexo</label>
                        <select name="sexo" class="form-select" required>
                            <option value="">Seleccione...</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Foto de Perfil (opcional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar Estudiante</button>
                    <a href="controlador.php?action=listar" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>