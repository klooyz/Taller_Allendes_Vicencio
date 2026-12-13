<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Malla y Proyección de Ramos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container pb-5">
        <h2 class="mb-3">Panel Académico — <?php echo htmlspecialchars($_SESSION['nombre']); ?></h2>

        <?php if (!empty($mensajePanel)) : ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($mensajePanel); ?></div>
        <?php endif; ?>
        <?php if (!empty($errorPanel)) : ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($errorPanel); ?></div>
        <?php endif; ?>

        <!-- TARJETAS DE RESUMEN (SP 1: sp_resumen_academico) -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card text-center shadow-sm p-3">
                    <small class="text-muted">Ramos Aprobados</small>
                    <h3 class="text-success mb-0"><?php echo $resumen['total_aprobados'] ?? 0; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm p-3">
                    <small class="text-muted">Cursando / Reprobados</small>
                    <h3 class="mb-0">
                        <span class="text-primary"><?php echo $resumen['total_cursando'] ?? 0; ?></span> /
                        <span class="text-danger"><?php echo $resumen['total_reprobados'] ?? 0; ?></span>
                    </h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm p-3">
                    <small class="text-muted">Créditos SCT Aprobados</small>
                    <h3 class="mb-0"><?php echo $resumen['creditos_aprobados'] ?? 0; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm p-3">
                    <small class="text-muted">Avance de Carrera</small>
                    <h3 class="text-dark mb-0"><?php echo $resumen['porcentaje_avance'] ?? 0; ?>%</h3>
                </div>
            </div>
        </div>

        <!-- REGISTRAR / ACTUALIZAR RAMO (SP 3: sp_registrar_ramo_historial) -->
        <div class="card shadow-sm p-4 mb-4">
            <h5 class="mb-3">Registrar o Actualizar Ramo en mi Historial</h5>
            <form action="controlador.php?action=registrar_ramo" method="POST" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Asignatura</label>
                    <select name="id_asignatura" class="form-select" required>
                        <?php foreach ($asignaturas as $asig) : ?>
                            <option value="<?php echo $asig['id']; ?>">
                                [Sem <?php echo $asig['nivel_malla']; ?>] <?php echo htmlspecialchars($asig['codigo'] . ' - ' . $asig['nombre'] . ' (' . $asig['creditos_sct'] . ' SCT)'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="cursando">Cursando</option>
                        <option value="aprobado">Aprobado</option>
                        <option value="reprobado">Reprobado</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Periodo</label>
                    <select name="periodo_academico" class="form-select">
                        <option value="">(Auto activo)</option>
                        <?php foreach ($periodos as $p) : ?>
                            <option value="<?php echo htmlspecialchars($p['codigo']); ?>">
                                <?php echo htmlspecialchars($p['codigo'] . ' (' . $p['estado'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Guardar</button>
                </div>
            </form>
        </div>

        <!-- PROYECCIÓN DE RAMOS DISPONIBLES (SP 2: sp_ramos_disponibles) -->
        <div class="card shadow-sm p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Proyección: Ramos Disponibles para Tomar (Semestre <?php echo strtoupper($tipoSemestre); ?>)</h5>
                <div>
                    <a href="controlador.php?action=mi_panel&semestre=impar" class="btn btn-sm <?php echo $tipoSemestre === 'impar' ? 'btn-dark' : 'btn-outline-dark'; ?>">Semestre Impar</a>
                    <a href="controlador.php?action=mi_panel&semestre=par" class="btn btn-sm <?php echo $tipoSemestre === 'par' ? 'btn-dark' : 'btn-outline-dark'; ?>">Semestre Par</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th>Código</th>
                            <th>Asignatura</th>
                            <th>Semestre Malla</th>
                            <th>Créditos SCT</th>
                            <th>Se dicta en</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ramosDisponibles as $ramo) : ?>
                        <tr>
                            <td><b><?php echo htmlspecialchars($ramo['codigo']); ?></b></td>
                            <td><?php echo htmlspecialchars($ramo['nombre']); ?></td>
                            <td>Nivel <?php echo $ramo['nivel_malla']; ?></td>
                            <td><?php echo $ramo['creditos_sct']; ?> SCT</td>
                            <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($ramo['dicta_en']); ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- HISTORIAL ACTUAL -->
        <div class="card shadow-sm p-4">
            <h5 class="mb-3">Mi Historial Académico Registrado</h5>
            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Código</th>
                            <th>Asignatura</th>
                            <th>Nivel</th>
                            <th>SCT</th>
                            <th>Estado</th>
                            <th>Periodo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historial as $h) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($h['codigo']); ?></td>
                            <td><?php echo htmlspecialchars($h['nombre']); ?></td>
                            <td><?php echo $h['nivel_malla']; ?></td>
                            <td><?php echo $h['creditos_sct']; ?></td>
                            <td>
                                <?php
                                    $color = $h['estado'] === 'aprobado' ? 'success' : ($h['estado'] === 'reprobado' ? 'danger' : 'primary');
                                ?>
                                <span class="badge bg-<?php echo $color; ?>"><?php echo htmlspecialchars($h['estado']); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($h['periodo_academico'] ?? '-'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>