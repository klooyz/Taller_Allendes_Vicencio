<?php
require_once 'auth.php';
require_once 'model.php';

class Estudiantes_controller {
    private $model;

    public function __construct() {
        $this->model = new Estudiantes_model();
    }

    private function subirFoto() {
        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $carpeta = 'uploads/';
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }
        $extension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($extension, $permitidas)) {
            return null;
        }
        $nombreArchivo = 'foto_' . time() . '_' . rand(100, 999) . '.' . $extension;
        $rutaDestino = $carpeta . $nombreArchivo;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $rutaDestino)) {
            return $rutaDestino;
        }
        return null;
    }

    // --- LOGIN / LOGOUT ---
    public function mostrarLogin($errorLogin = '') {
        include 'login.php';
    }

    public function procesarLogin() {
        $rut = trim($_POST['rut'] ?? '');
        $password = $_POST['password'] ?? '';
        $usuario = $this->model->getUsuarioPorRut($rut);

        if ($usuario && $usuario['activo'] == 1 && password_verify($password, $usuario['password_hash'])) {
            $_SESSION['rut'] = $usuario['rut_estudiante'];
            $_SESSION['nombre'] = $usuario['nombre'] . ' ' . $usuario['apellido_paterno'];
            $_SESSION['rol'] = $usuario['rol'];
            $this->model->actualizarUltimoLogin($usuario['rut_estudiante']);

            header('Location: controlador.php?action=' . ($usuario['rol'] === 'admin' ? 'listar' : 'mi_panel'));
            exit;
        } else {
            $this->mostrarLogin('RUT o contraseña incorrectos (o usuario inactivo).');
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: controlador.php?action=login');
        exit;
    }

    // --- FUNCIÓN PRINCIPAL DEL NEGOCIO (HISTORIAL + PROYECCIÓN CON 3 SP) ---
    public function mostrarPanelEstudiante($mensajePanel = '', $errorPanel = '') {
        requerirLogin();
        $rut = $_SESSION['rut'];
        $tipoSemestre = $_GET['semestre'] ?? 'par';
        if (!in_array($tipoSemestre, ['impar', 'par'])) {
            $tipoSemestre = 'par';
        }

        $resumen = $this->model->getResumenAcademicoSP($rut);
        $ramosDisponibles = $this->model->getRamosDisponiblesSP($rut, $tipoSemestre);
        $historial = $this->model->getHistorialEstudiante($rut);
        $asignaturas = $this->model->getAsignaturas();
        $periodos = $this->model->getPeriodos();

        include 'mi_panel.php';
    }

    public function registrarRamo() {
        requerirLogin();
        $rut = $_SESSION['rut'];
        $idAsignatura = (int) ($_POST['id_asignatura'] ?? 0);
        $estado = $_POST['estado'] ?? 'cursando';
        $periodo = $_POST['periodo_academico'] ?? '';

        try {
            $this->model->registrarRamoHistorialSP($rut, $idAsignatura, $estado, $periodo);
            $this->mostrarPanelEstudiante('Ramo registrado/actualizado correctamente en tu historial.');
        } catch (PDOException $e) {
            $this->mostrarPanelEstudiante('', 'Regla de negocio / Trigger: ' . $e->getMessage());
        }
    }

    // --- AUDITORÍA (solo admin) ---
    public function mostrarAuditoria() {
        requerirAdmin();
        $auditoria = $this->model->getAuditoria();
        include 'auditoria_view.php';
    }

    // --- CRUD ESTUDIANTES (solo admin) ---
    public function cargarEstudiantes() {
        requerirAdmin();
        $estudiantes = $this->model->getEstudiantes();
        include 'estudiantes_view.php';
    }

    public function mostrarFormulario() {
        requerirAdmin();
        include 'crear_estudiantes.php';
    }

public function agregarEstudiantes() {
        requerirAdmin();
        $foto = $this->subirFoto();
        $rut = formatearRutSinPuntos($_POST['rut'] ?? '');
        try {
            $this->model->insertEstudiantes(
                $rut,
                $_POST['nombre'],
                $_POST['apellido_paterno'],
                $_POST['apellido_materno'],
                $_POST['correo'],
                $_POST['tipo_jornada'],
                $_POST['sexo'],
                $_POST['edad'],
                $foto
            );
            header('Location: controlador.php?action=listar');
            exit;
        } catch (PDOException $e) {
            echo "<div style='padding:20px;font-family:sans-serif;'>
                    <h3>Error al agregar estudiante (Validación / Trigger)</h3>
                    <p>" . htmlspecialchars($e->getMessage()) . "</p>
                    <a href='controlador.php?action=agregar'>Volver</a>
                  </div>";
        }
    }

    public function mostrarEditarFormulario($rut) {
        requerirAdmin();
        $estudiante = $this->model->getEstudiantePorRut($rut);
        include 'editar_estudiantes.php';
    }

    public function editarEstudiantes() {
        requerirAdmin();
        $foto = $this->subirFoto();
        $this->model->updateEstudiantes(
            $_POST['rut'],
            $_POST['nombre'],
            $_POST['apellido_paterno'],
            $_POST['apellido_materno'],
            $_POST['correo'],
            $_POST['tipo_jornada'],
            $_POST['sexo'],
            $_POST['edad'],
            $foto
        );
        header('Location: controlador.php?action=listar');
        exit;
    }

    public function eliminarEstudiantes($rut) {
        requerirAdmin();
        $this->model->deleteEstudiantes($rut);
        header('Location: controlador.php?action=listar');
        exit;
    }

    // --- USUARIOS (solo admin) ---
    public function mostrarCrearUsuario($mensaje = '') {
        requerirAdmin();
        $estudiantes = $this->model->getEstudiantes();
        include 'crear_usuario.php';
    }

    public function guardarUsuario() {
        requerirAdmin();
        $rut = $_POST['rut_estudiante'];
        $hash = hashPasswordSeguro($_POST['password']);
        $rol = $_POST['rol'];
        $activo = isset($_POST['activo']) ? 1 : 0;

        $this->model->insertUsuario($rut, $hash, $rol, $activo);
        $this->mostrarCrearUsuario("Usuario guardado correctamente para el RUT $rut.");
    }
}

$estudianteController = new Estudiantes_controller();
$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'login':
        $estudianteController->mostrarLogin();
        break;
    case 'procesar_login':
        $estudianteController->procesarLogin();
        break;
    case 'logout':
        $estudianteController->logout();
        break;
    case 'mi_panel':
        $estudianteController->mostrarPanelEstudiante();
        break;
    case 'registrar_ramo':
        $estudianteController->registrarRamo();
        break;
    case 'auditoria':
        $estudianteController->mostrarAuditoria();
        break;
    case 'listar':
        $estudianteController->cargarEstudiantes();
        break;
    case 'agregar':
        $estudianteController->mostrarFormulario();
        break;
    case 'insertar':
        $estudianteController->agregarEstudiantes();
        break;
    case 'editar':
        $estudianteController->mostrarEditarFormulario($_GET['rut']);
        break;
    case 'actualizar':
        $estudianteController->editarEstudiantes();
        break;
    case 'eliminar':
        $estudianteController->eliminarEstudiantes($_GET['rut']);
        break;
    case 'crear_usuario':
        $estudianteController->mostrarCrearUsuario();
        break;
    case 'guardar_usuario':
        $estudianteController->guardarUsuario();
        break;
    default:
        $estudianteController->mostrarLogin();
        break;
}
?>