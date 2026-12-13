<?php
require_once 'auth.php';

$conexion = new PDO("mysql:host=localhost;dbname=taller_integrador;charset=utf8mb4", "root", "");
$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$hash = hashPasswordSeguro('123456');
$stmt = $conexion->prepare("UPDATE usuarios SET password_hash = :hash, activo = 1");
$stmt->execute([':hash' => $hash]);

echo "<h3>Claves actualizadas a: 123456 (Filas modificadas: " . $stmt->rowCount() . ")</h3>";

$usuarios = $conexion->query("
    SELECT u.rut_estudiante, u.rol, u.activo, e.nombre
    FROM usuarios u
    LEFT JOIN estudiantes e ON e.rut = u.rut_estudiante
")->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($usuarios);
echo "</pre>";

echo "<a href='controlador.php?action=login'>Ir al Login</a>";
?>