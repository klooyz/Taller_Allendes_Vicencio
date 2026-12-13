<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - Malla UCEN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px;">
        <h3 class="text-center mb-3">Malla Inteligente UCEN</h3>
        <p class="text-muted text-center small">Ingresa con tu RUT y contraseña</p>

        <?php if (!empty($errorLogin)) : ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($errorLogin); ?></div>
        <?php endif; ?>

        <form action="controlador.php?action=procesar_login" method="POST">
            <div class="mb-3">
                <label class="form-label">RUT</label>
                <input type="text" name="rut" class="form-control" placeholder="Ej: 21.123.456-7" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Ingresar</button>
        </form>
    </div>
</body>
</html>