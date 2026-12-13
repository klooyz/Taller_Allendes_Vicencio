<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function hashPasswordSeguro($password) {
    $algoritmo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
    return password_hash($password, $algoritmo);
}

function requerirLogin() {
    if (!isset($_SESSION['rut'])) {
        header('Location: controlador.php?action=login');
        exit;
    }
}

function requerirAdmin() {
    requerirLogin();
    if ($_SESSION['rol'] !== 'admin') {
        echo "<div style='font-family:sans-serif;padding:30px;'>
                <h2>Acceso denegado</h2>
                <p>Esta sección es exclusiva para administradores.</p>
                <a href='controlador.php?action=mi_panel'>Volver a mi panel</a>
              </div>";
        exit;
    }
}

function limpiarRut($rut) {
    return strtoupper(preg_replace('/[^0-9kK]/', '', trim($rut)));
}

function formatearRutSinPuntos($rut) {
    $limpio = limpiarRut($rut);
    if (strlen($limpio) < 2) {
        return $limpio;
    }
    return substr($limpio, 0, -1) . '-' . substr($limpio, -1);
}

?>