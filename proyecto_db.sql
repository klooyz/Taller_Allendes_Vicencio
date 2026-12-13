-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2026 a las 16:11:21
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyecto_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignaturas`
--

CREATE TABLE `asignaturas` (
  `id` int(11) NOT NULL,
  `codigo` varchar(10) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `nivel_malla` int(11) NOT NULL,
  `creditos_sct` int(11) NOT NULL,
  `dicta_en` enum('impar','par','ambos') NOT NULL,
  `req_semestre_aprobado` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `asignaturas`
--

INSERT INTO `asignaturas` (`id`, `codigo`, `nombre`, `nivel_malla`, `creditos_sct`, `dicta_en`, `req_semestre_aprobado`) VALUES
(1, 'MAT101', 'Introducción a las Matemáticas', 1, 7, 'impar', 0),
(2, 'FIS101', 'Introducción a la Física', 1, 7, 'impar', 0),
(3, 'ICI101', 'Introducción a la Ingeniería en Computación e Informática', 1, 9, 'impar', 0),
(4, 'CSI101', 'Curso Sello Institucional I: Inglés I', 1, 4, 'impar', 0),
(5, 'FBV101', 'Formación Básica para la Vida Académica I', 1, 4, 'impar', 0),
(6, 'ALG102', 'Álgebra I', 2, 7, 'par', 0),
(7, 'CAL102', 'Cálculo I', 2, 7, 'par', 0),
(8, 'FIS102', 'Mecánica', 2, 7, 'par', 0),
(9, 'CSI102', 'Curso Sello Institucional II: Inglés II', 2, 4, 'par', 0),
(10, 'FBV102', 'Formación Básica para la Vida Académica II', 2, 4, 'par', 0),
(11, 'ALG103', 'Álgebra II', 3, 5, 'impar', 0),
(12, 'CAL103', 'Cálculo II', 3, 5, 'impar', 0),
(13, 'FIS103', 'Electricidad y Magnetismo', 3, 5, 'impar', 0),
(14, 'CSI103', 'Curso Sello Institucional III', 3, 4, 'impar', 0),
(15, 'ING103', 'Inglés Comunicacional', 3, 5, 'impar', 0),
(16, 'PRG101', 'Programación Computacional', 3, 5, 'impar', 0),
(17, 'MAT104', 'Ecuaciones Diferenciales', 4, 5, 'par', 0),
(18, 'CAL104', 'Cálculo III', 4, 5, 'par', 0),
(19, 'FIS104', 'Ondas, óptica y calor', 4, 5, 'par', 0),
(20, 'CSI104', 'Curso Sello Institucional IV', 4, 4, 'par', 0),
(21, 'TLL101', 'Taller Integrador I', 4, 5, 'par', 3),
(22, 'PRG102', 'Programación orientada a objetos', 4, 7, 'par', 0),
(23, 'ARQ101', 'Arquitectura de computadores', 5, 5, 'impar', 0),
(24, 'EST101', 'Probabilidad y estadística', 5, 5, 'impar', 0),
(25, 'INT101', 'Interdisciplinar', 5, 4, 'impar', 0),
(26, 'QUI101', 'Química general', 5, 7, 'impar', 0),
(27, 'PRG103', 'Estructura de datos', 5, 5, 'impar', 0),
(28, 'ADM101', 'Administración', 5, 4, 'impar', 0),
(29, 'EST102', 'Métodos Estadísticos', 6, 5, 'par', 0),
(30, 'ECO101', 'Fundamentos de Economía', 6, 4, 'par', 0),
(31, 'BD101', 'Bases de Datos', 6, 6, 'par', 0),
(32, 'SOP101', 'Sistemas Operativos', 6, 6, 'par', 0),
(33, 'INT102', 'Interdisciplinar A+S', 6, 4, 'par', 0),
(34, 'ALG201', 'Complejidad de Algoritmos', 6, 5, 'par', 0),
(35, 'ASI101', 'Análisis y diseño de sistemas de información', 7, 7, 'impar', 0),
(36, 'CON101', 'Contabilidad y costos', 7, 6, 'impar', 0),
(37, 'BD102', 'Tópicos avanzados de datos', 7, 6, 'impar', 0),
(38, 'RED101', 'Redes de datos y sistemas distribuidos', 7, 6, 'impar', 0),
(39, 'INV101', 'Investigación operativa', 7, 5, 'impar', 0),
(40, 'CIB101', 'Ciberseguridad', 8, 5, 'par', 0),
(41, 'BD103', 'Minería de datos', 8, 5, 'par', 0),
(42, 'AUT101', 'Automatización', 8, 5, 'par', 0),
(43, 'EVP101', 'Evaluación de proyectos', 8, 7, 'par', 0),
(44, 'TLL102', 'Taller Integrador II', 8, 3, 'par', 7),
(45, 'ISO101', 'Ingeniería de software', 8, 5, 'par', 0),
(46, 'TEC101', 'Tecnologías Emergentes', 9, 4, 'impar', 0),
(47, 'BD104', 'Proyecto Big Data', 9, 4, 'impar', 0),
(48, 'IA101', 'Inteligencia Artificial', 9, 4, 'impar', 0),
(49, 'ISO102', 'Gestión de calidad de software', 9, 5, 'impar', 0),
(50, 'INN101', 'Innovación y emprendimiento', 9, 4, 'impar', 0),
(51, 'PRA101', 'Práctica Operacional', 9, 11, 'impar', 7),
(52, 'PT101', 'Proyecto de Título I', 10, 7, 'par', 9),
(53, 'BD105', 'Ingeniería y Gobierno de datos', 10, 7, 'par', 0),
(54, 'IA102', 'Sistemas inteligentes', 10, 7, 'par', 0),
(55, 'EVP102', 'Dirección y evaluación de Proyectos informáticos', 10, 7, 'par', 0),
(56, 'PT102', 'Proyecto de Título II', 11, 12, 'impar', 0),
(57, 'PIN101', 'Proyecto de Informática', 11, 3, 'impar', 0),
(58, 'GES101', 'Gestión y planificación estratégica', 11, 4, 'impar', 0),
(59, 'PRA102', 'Práctica profesional', 11, 11, 'impar', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiantes`
--

CREATE TABLE `estudiantes` (
  `rut` varchar(12) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido_paterno` varchar(50) NOT NULL,
  `apellido_materno` varchar(50) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `tipo_jornada` enum('Diurno','Vespertino') NOT NULL,
  `sexo` enum('Masculino','Femenino','Otro') NOT NULL,
  `edad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estudiantes`
--

INSERT INTO `estudiantes` (`rut`, `nombre`, `apellido_paterno`, `apellido_materno`, `correo`, `tipo_jornada`, `sexo`, `edad`) VALUES
('21.123.456-7', 'Estudiante', 'Prueba', 'UCEN', 'estudiante@alumnos.ucentral.cl', 'Diurno', 'Masculino', 20),
('21928109-9', 'Diego', 'Allendes', 'Farias', 'elnotyyy@gmail.com', 'Diurno', '', 21),
('22027541-8', 'Pablo', 'Vicencio', 'Cisternas', 'ap.vicencioc@gmail.com', 'Vespertino', 'Femenino', 20);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_academico`
--

CREATE TABLE `historial_academico` (
  `id` int(11) NOT NULL,
  `rut_estudiante` varchar(12) NOT NULL,
  `id_asignatura` int(11) NOT NULL,
  `estado` enum('aprobado','reprobado','cursando') NOT NULL,
  `periodo_academico` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `historial_academico`
--

INSERT INTO `historial_academico` (`id`, `rut_estudiante`, `id_asignatura`, `estado`, `periodo_academico`) VALUES
(1, '21.123.456-7', 1, 'aprobado', '2026-1'),
(2, '21.123.456-7', 2, 'aprobado', '2026-1'),
(3, '21.123.456-7', 3, 'aprobado', '2026-1'),
(4, '21.123.456-7', 4, 'aprobado', '2026-1'),
(5, '21.123.456-7', 5, 'aprobado', '2026-1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prerrequisitos`
--

CREATE TABLE `prerrequisitos` (
  `id_asignatura` int(11) NOT NULL,
  `id_prerrequisito` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `prerrequisitos`
--

INSERT INTO `prerrequisitos` (`id_asignatura`, `id_prerrequisito`) VALUES
(6, 1),
(7, 1),
(8, 2),
(9, 4),
(11, 6),
(12, 7),
(13, 8),
(15, 9),
(17, 12),
(19, 13),
(22, 16),
(24, 12),
(27, 22),
(29, 24),
(30, 28),
(31, 21),
(32, 23),
(34, 27),
(35, 22),
(36, 30),
(37, 31),
(38, 32),
(40, 38),
(41, 37),
(43, 36),
(45, 35),
(47, 41),
(48, 42),
(49, 45),
(53, 47),
(54, 48),
(55, 49),
(56, 52),
(59, 51);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `rut_estudiante` varchar(12) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `ultimo_login` datetime DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`rut_estudiante`, `password_hash`, `activo`, `ultimo_login`, `creado_en`) VALUES
('21.123.456-7', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4J/HS.i8eO', 1, NULL, '2026-11-30 14:44:24');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asignaturas`
--
ALTER TABLE `asignaturas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD PRIMARY KEY (`rut`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `historial_academico`
--
ALTER TABLE `historial_academico`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_estudiante_asignatura` (`rut_estudiante`,`id_asignatura`),
  ADD KEY `fk_historial_asignatura` (`id_asignatura`);

--
-- Indices de la tabla `prerrequisitos`
--
ALTER TABLE `prerrequisitos`
  ADD PRIMARY KEY (`id_asignatura`,`id_prerrequisito`),
  ADD KEY `fk_prerrequisitos_requisito` (`id_prerrequisito`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`rut_estudiante`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignaturas`
--
ALTER TABLE `asignaturas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT de la tabla `historial_academico`
--
ALTER TABLE `historial_academico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `historial_academico`
--
ALTER TABLE `historial_academico`
  ADD CONSTRAINT `fk_historial_asignatura` FOREIGN KEY (`id_asignatura`) REFERENCES `asignaturas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_historial_estudiante` FOREIGN KEY (`rut_estudiante`) REFERENCES `estudiantes` (`rut`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `prerrequisitos`
--
ALTER TABLE `prerrequisitos`
  ADD CONSTRAINT `fk_prerrequisitos_asignatura` FOREIGN KEY (`id_asignatura`) REFERENCES `asignaturas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_prerrequisitos_requisito` FOREIGN KEY (`id_prerrequisito`) REFERENCES `asignaturas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_estudiante` FOREIGN KEY (`rut_estudiante`) REFERENCES `estudiantes` (`rut`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
