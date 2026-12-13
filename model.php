<?php
class Estudiantes_model {
    private $conexion;

    public function __construct() {
        $this->conexion = new PDO("mysql:host=localhost;dbname=taller_integrador;charset=utf8mb4", "root", "");
        $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // --- AUTENTICACIÓN Y USUARIOS ---
public function getUsuarioPorRut($rut) {
        $rutLimpio = limpiarRut($rut);
        $query = "SELECT u.rut_estudiante, u.password_hash, u.activo, u.rol, e.nombre, e.apellido_paterno
                  FROM usuarios u
                  JOIN estudiantes e ON e.rut = u.rut_estudiante
                  WHERE REPLACE(REPLACE(u.rut_estudiante, '.', ''), '-', '') = :rutLimpio";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':rutLimpio', $rutLimpio);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarUltimoLogin($rut) {
        $query = "UPDATE usuarios SET ultimo_login = NOW() WHERE rut_estudiante = :rut";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':rut', $rut);
        return $statement->execute();
    }

    public function insertUsuario($rutEstudiante, $passwordHash, $rol, $activo) {
        $query = "INSERT INTO usuarios (rut_estudiante, password_hash, rol, activo)
                  VALUES (:rut, :hash, :rol, :activo)
                  ON DUPLICATE KEY UPDATE
                    password_hash = VALUES(password_hash),
                    rol = VALUES(rol),
                    activo = VALUES(activo)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':rut', $rutEstudiante);
        $statement->bindParam(':hash', $passwordHash);
        $statement->bindParam(':rol', $rol);
        $statement->bindParam(':activo', $activo, PDO::PARAM_INT);
        return $statement->execute();
    }

    // --- CRUD ESTUDIANTES ---
    public function getEstudiantes() {
        $query = "SELECT * FROM estudiantes ORDER BY apellido_paterno ASC";
        $statement = $this->conexion->query($query);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEstudiantePorRut($rut) {
        $query = "SELECT * FROM estudiantes WHERE rut = :rut";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':rut', $rut);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function insertEstudiantes($rut, $nombre, $apellidoPaterno, $apellidoMaterno, $correo, $tipoJornada, $sexo, $edad, $foto = null) {
        $query = "INSERT INTO estudiantes (rut, nombre, apellido_paterno, apellido_materno, correo, tipo_jornada, sexo, edad, foto)
                  VALUES (:rut, :nombre, :apellidoPaterno, :apellidoMaterno, :correo, :tipoJornada, :sexo, :edad, :foto)";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':rut', $rut);
        $statement->bindParam(':nombre', $nombre);
        $statement->bindParam(':apellidoPaterno', $apellidoPaterno);
        $statement->bindParam(':apellidoMaterno', $apellidoMaterno);
        $statement->bindParam(':correo', $correo);
        $statement->bindParam(':tipoJornada', $tipoJornada);
        $statement->bindParam(':sexo', $sexo);
        $statement->bindParam(':edad', $edad, PDO::PARAM_INT);
        $statement->bindParam(':foto', $foto);
        return $statement->execute();
    }

    public function updateEstudiantes($rut, $nombre, $apellidoPaterno, $apellidoMaterno, $correo, $tipoJornada, $sexo, $edad, $foto = null) {
        if ($foto !== null) {
            $query = "UPDATE estudiantes
                      SET nombre = :nombre, apellido_paterno = :apellidoPaterno, apellido_materno = :apellidoMaterno,
                          correo = :correo, tipo_jornada = :tipoJornada, sexo = :sexo, edad = :edad, foto = :foto
                      WHERE rut = :rut";
        } else {
            $query = "UPDATE estudiantes
                      SET nombre = :nombre, apellido_paterno = :apellidoPaterno, apellido_materno = :apellidoMaterno,
                          correo = :correo, tipo_jornada = :tipoJornada, sexo = :sexo, edad = :edad
                      WHERE rut = :rut";
        }
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':rut', $rut);
        $statement->bindParam(':nombre', $nombre);
        $statement->bindParam(':apellidoPaterno', $apellidoPaterno);
        $statement->bindParam(':apellidoMaterno', $apellidoMaterno);
        $statement->bindParam(':correo', $correo);
        $statement->bindParam(':tipoJornada', $tipoJornada);
        $statement->bindParam(':sexo', $sexo);
        $statement->bindParam(':edad', $edad, PDO::PARAM_INT);
        if ($foto !== null) {
            $statement->bindParam(':foto', $foto);
        }
        return $statement->execute();
    }

    public function deleteEstudiantes($rut) {
        $query = "DELETE FROM estudiantes WHERE rut = :rut";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':rut', $rut);
        return $statement->execute();
    }

    // --- PROCEDIMIENTOS ALMACENADOS (3 SP DE LA PAUTA) ---
    public function getResumenAcademicoSP($rut) {
        $statement = $this->conexion->prepare("CALL sp_resumen_academico(:rut)");
        $statement->bindParam(':rut', $rut);
        $statement->execute();
        $resultado = $statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $resultado;
    }

    public function getRamosDisponiblesSP($rut, $tipoSemestre) {
        $statement = $this->conexion->prepare("CALL sp_ramos_disponibles(:rut, :tipo)");
        $statement->bindParam(':rut', $rut);
        $statement->bindParam(':tipo', $tipoSemestre);
        $statement->execute();
        $resultado = $statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $resultado;
    }

    public function registrarRamoHistorialSP($rut, $idAsignatura, $estado, $periodo) {
        $statement = $this->conexion->prepare("CALL sp_registrar_ramo_historial(:rut, :idAsig, :estado, :periodo)");
        $statement->bindParam(':rut', $rut);
        $statement->bindParam(':idAsig', $idAsignatura, PDO::PARAM_INT);
        $statement->bindParam(':estado', $estado);
        $statement->bindParam(':periodo', $periodo);
        $ok = $statement->execute();
        $statement->closeCursor();
        return $ok;
    }

    // --- CONSULTAS DE APOYO PARA EL NEGOCIO Y AUDITORÍA ---
    public function getHistorialEstudiante($rut) {
        $query = "SELECT h.id, a.codigo, a.nombre, a.nivel_malla, a.creditos_sct, h.estado, h.periodo_academico
                  FROM historial_academico h
                  JOIN asignaturas a ON a.id = h.id_asignatura
                  WHERE h.rut_estudiante = :rut
                  ORDER BY a.nivel_malla ASC, a.codigo ASC";
        $statement = $this->conexion->prepare($query);
        $statement->bindParam(':rut', $rut);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAsignaturas() {
        $query = "SELECT id, codigo, nombre, nivel_malla, creditos_sct FROM asignaturas ORDER BY nivel_malla ASC, codigo ASC";
        $statement = $this->conexion->query($query);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPeriodos() {
        $query = "SELECT codigo, estado FROM periodos_academicos ORDER BY anio DESC, semestre DESC";
        $statement = $this->conexion->query($query);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAuditoria() {
        $query = "SELECT * FROM auditoria_academica ORDER BY fecha DESC, id DESC";
        $statement = $this->conexion->query($query);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>