-- phpMyAdmin SQL Dump
-- SC-502 Ambiente Web Cliente / Servidor
-- Proyecto Final: Plataforma Web para la Gestión y Comunicación de Calificaciones Estudiantiles
-- Versión Simplificada: Alineada 100% con Avance 1 y Sitemap
-- Servidor: 127.0.0.1 (XAMPP / MariaDB / MySQL)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sc502_proyecto`
--
CREATE DATABASE IF NOT EXISTS `sc502_proyecto` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sc502_proyecto`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
-- Rol único de profesor.
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
-- Credenciales: profesor@sc502.local / admin
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password_hash`, `activo`, `creado_en`) VALUES
(1, 'Prof. Carlos Mendoza', 'profesor@sc502.local', '$2y$10$sIvSOJBABa4u4xwAD8a8ku1PvTcXqjRjBaw9frVGfY.roRvAXF8CG', 1, current_timestamp());

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupos`
-- Los 3 pesos definidos en Avance 1: cotidiano, tareas y exámenes (suman 100%).
--

DROP TABLE IF EXISTS `grupos`;
CREATE TABLE `grupos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `materia` varchar(150) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `peso_cotidiano` decimal(5,2) NOT NULL DEFAULT 30.00,
  `peso_tareas` decimal(5,2) NOT NULL DEFAULT 20.00,
  `peso_examenes` decimal(5,2) NOT NULL DEFAULT 50.00,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  CONSTRAINT `chk_pesos_100` CHECK (`peso_cotidiano` + `peso_tareas` + `peso_examenes` = 100.00)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `grupos`
--

INSERT INTO `grupos` (`id`, `usuario_id`, `nombre`, `materia`, `periodo`, `peso_cotidiano`, `peso_tareas`, `peso_examenes`, `activo`, `creado_en`) VALUES
(1, 1, 'Grupo 10-A', 'Matemáticas', '2026-I', 30.00, 20.00, 50.00, 1, current_timestamp()),
(2, 1, 'Grupo 11-B', 'Física', '2026-I', 25.00, 25.00, 50.00, 1, current_timestamp());

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiantes`
-- Incluye directamente los datos del encargado para envío de alertas (sin tabla extra).
--

DROP TABLE IF EXISTS `estudiantes`;
CREATE TABLE `estudiantes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `grupo_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `apellidos` varchar(120) NOT NULL,
  `encargado_nombre` varchar(150) NOT NULL,
  `encargado_email` varchar(190) NOT NULL,
  `estado` enum('activo','inactivo') NOT NULL DEFAULT 'activo',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estudiantes`
--

INSERT INTO `estudiantes` (`id`, `grupo_id`, `nombre`, `apellidos`, `encargado_nombre`, `encargado_email`, `estado`, `creado_en`) VALUES
(1, 1, 'Juan José', 'Pérez Salazar', 'Rodrigo Pérez Araya', 'rodrigo.perez@padres.local', 'activo', current_timestamp()),
(2, 1, 'María Jimena', 'Gómez Castro', 'Carmen Castro Morales', 'carmen.castro@padres.local', 'activo', current_timestamp()),
(3, 1, 'Carlos Andrés', 'Soto Montero', 'Guillermo Soto Ramírez', 'guillermo.soto@padres.local', 'activo', current_timestamp()),
(4, 1, 'Lucía Fernanda', 'Rojas Mora', 'Ana María Mora Quesada', 'ana.mora@padres.local', 'activo', current_timestamp()),
(5, 2, 'David Alejandro', 'Vargas Solano', 'Patricia Solano Cordero', 'patricia.solano@padres.local', 'activo', current_timestamp());

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluaciones`
-- Tipos exactos del documento: 'cotidiano', 'tarea', 'examen'.
--

DROP TABLE IF EXISTS `evaluaciones`;
CREATE TABLE `evaluaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `grupo_id` bigint(20) UNSIGNED NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `tipo` enum('cotidiano','tarea','examen') NOT NULL,
  `puntos_totales` decimal(6,2) NOT NULL,
  `fecha_entrega` date NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  CONSTRAINT `chk_puntos_totales` CHECK (`puntos_totales` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `evaluaciones`
--

INSERT INTO `evaluaciones` (`id`, `grupo_id`, `titulo`, `tipo`, `puntos_totales`, `fecha_entrega`, `creado_en`) VALUES
(1, 1, 'Examen Parcial 1', 'examen', 50.00, '2026-03-15', current_timestamp()),
(2, 1, 'Tarea 1 - Ecuaciones', 'tarea', 20.00, '2026-03-22', current_timestamp()),
(3, 2, 'Prueba Corta Física', 'examen', 30.00, '2026-03-18', current_timestamp());

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones`
-- Permite ingreso de puntos, nota personalizada (0-100) y estado de entrega.
--

DROP TABLE IF EXISTS `calificaciones`;
CREATE TABLE `calificaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `evaluacion_id` bigint(20) UNSIGNED NOT NULL,
  `estudiante_id` bigint(20) UNSIGNED NOT NULL,
  `puntos_obtenidos` decimal(6,2) DEFAULT NULL,
  `nota_personalizada` decimal(5,2) DEFAULT NULL,
  `estado` enum('pendiente','calificada','no_entregada') NOT NULL DEFAULT 'pendiente',
  `observaciones` text DEFAULT NULL,
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  CONSTRAINT `chk_calif_rangos` CHECK (
    (`puntos_obtenidos` IS NULL OR `puntos_obtenidos` >= 0) AND
    (`nota_personalizada` IS NULL OR `nota_personalizada` BETWEEN 0 AND 100)
  )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `calificaciones`
--

INSERT INTO `calificaciones` (`id`, `evaluacion_id`, `estudiante_id`, `puntos_obtenidos`, `nota_personalizada`, `estado`, `observaciones`, `actualizado_en`) VALUES
(1, 1, 1, 46.00, NULL, 'calificada', 'Excelente desempeño', current_timestamp()),
(2, 1, 2, NULL, NULL, 'pendiente', 'Pendiente de calificar por reposición', current_timestamp()),
(3, 1, 3, 38.00, NULL, 'calificada', 'Requiere reforzar factorización', current_timestamp()),
(4, 1, 4, 44.00, NULL, 'calificada', 'Muy buen análisis', current_timestamp()),
(5, 2, 1, 20.00, NULL, 'calificada', 'Entregada a tiempo', current_timestamp()),
(6, 2, 2, 18.00, NULL, 'calificada', 'Muy buen trabajo', current_timestamp()),
(7, 2, 3, 15.00, NULL, 'calificada', 'Faltó el último ejercicio', current_timestamp()),
(8, 2, 4, 0.00, NULL, 'no_entregada', 'No presentó la tarea en fecha estipulada', current_timestamp()),
(9, 3, 5, NULL, NULL, 'pendiente', 'Pendiente de calificar', current_timestamp());

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias`
-- Registro diario por fecha y grupo.
--

DROP TABLE IF EXISTS `asistencias`;
CREATE TABLE `asistencias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `grupo_id` bigint(20) UNSIGNED NOT NULL,
  `estudiante_id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `estado` enum('presente','tardia','ausente','justificada') NOT NULL DEFAULT 'presente',
  `observaciones` varchar(255) DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asistencias`
--

INSERT INTO `asistencias` (`id`, `grupo_id`, `estudiante_id`, `fecha`, `estado`, `observaciones`, `creado_en`) VALUES
-- Juan (1): 4 ausencias
(1, 1, 1, '2026-03-01', 'ausente', 'Sin justificación', current_timestamp()),
(2, 1, 1, '2026-03-03', 'ausente', 'Sin justificación', current_timestamp()),
(3, 1, 1, '2026-03-08', 'ausente', 'Sin justificación', current_timestamp()),
(4, 1, 1, '2026-03-10', 'ausente', 'Sin justificación', current_timestamp()),

-- María (2): 4 presentes
(5, 1, 2, '2026-03-01', 'presente', NULL, current_timestamp()),
(6, 1, 2, '2026-03-03', 'presente', NULL, current_timestamp()),
(7, 1, 2, '2026-03-08', 'presente', NULL, current_timestamp()),
(8, 1, 2, '2026-03-10', 'presente', NULL, current_timestamp()),

-- Carlos (3): 3 ausencias, 1 presente
(9, 1, 3, '2026-03-01', 'ausente', 'Sin justificar', current_timestamp()),
(10, 1, 3, '2026-03-03', 'ausente', 'Sin justificar', current_timestamp()),
(11, 1, 3, '2026-03-08', 'ausente', 'Sin justificar', current_timestamp()),
(12, 1, 3, '2026-03-10', 'presente', NULL, current_timestamp()),

-- Lucía (4): 3 presentes, 1 tardía
(13, 1, 4, '2026-03-01', 'presente', NULL, current_timestamp()),
(14, 1, 4, '2026-03-03', 'tardia', 'Llegó 15 min tarde', current_timestamp()),
(15, 1, 4, '2026-03-08', 'presente', NULL, current_timestamp()),
(16, 1, 4, '2026-03-10', 'presente', NULL, current_timestamp()),

-- Grupo 2: David (5)
(17, 2, 5, '2026-03-02', 'presente', NULL, current_timestamp()),
(18, 2, 5, '2026-03-09', 'presente', NULL, current_timestamp());

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alertas`
-- Historial de alertas enviadas a los padres.
--

DROP TABLE IF EXISTS `alertas`;
CREATE TABLE `alertas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `estudiante_id` bigint(20) UNSIGNED NOT NULL,
  `grupo_id` bigint(20) UNSIGNED NOT NULL,
  `tipo` enum('ausencias','nota_incompleta') NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alertas`
--

INSERT INTO `alertas` (`id`, `estudiante_id`, `grupo_id`, `tipo`, `creado_en`) VALUES
(1, 3, 1, 'ausencias', '2026-03-09 14:20:00');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `grupos`
--
ALTER TABLE `grupos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_grupos_usuario` (`usuario_id`);

--
-- Indices de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_estudiantes_grupo` (`grupo_id`),
  ADD KEY `idx_estudiante_nombre` (`apellidos`, `nombre`);

--
-- Indices de la tabla `evaluaciones`
--
ALTER TABLE `evaluaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_evaluaciones_grupo` (`grupo_id`),
  ADD KEY `idx_evaluacion_fecha` (`fecha_entrega`);

--
-- Indices de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_evaluacion_estudiante` (`evaluacion_id`, `estudiante_id`),
  ADD KEY `fk_calificaciones_estudiante` (`estudiante_id`),
  ADD KEY `idx_calificacion_estado` (`estado`);

--
-- Indices de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_grupo_estudiante_fecha` (`grupo_id`, `estudiante_id`, `fecha`),
  ADD KEY `fk_asistencias_estudiante` (`estudiante_id`);

--
-- Indices de la tabla `alertas`
--
ALTER TABLE `alertas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_alertas_estudiante` (`estudiante_id`),
  ADD KEY `fk_alertas_grupo` (`grupo_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

ALTER TABLE `usuarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `grupos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `estudiantes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `evaluaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `calificaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

ALTER TABLE `asistencias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

ALTER TABLE `alertas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas (Llaves Foráneas)
--

ALTER TABLE `grupos`
  ADD CONSTRAINT `fk_grupos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE;

ALTER TABLE `estudiantes`
  ADD CONSTRAINT `fk_estudiantes_grupo` FOREIGN KEY (`grupo_id`) REFERENCES `grupos` (`id`) ON UPDATE CASCADE;

ALTER TABLE `evaluaciones`
  ADD CONSTRAINT `fk_evaluaciones_grupo` FOREIGN KEY (`grupo_id`) REFERENCES `grupos` (`id`) ON UPDATE CASCADE;

ALTER TABLE `calificaciones`
  ADD CONSTRAINT `fk_calificaciones_evaluacion` FOREIGN KEY (`evaluacion_id`) REFERENCES `evaluaciones` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_calificaciones_estudiante` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON UPDATE CASCADE;

ALTER TABLE `asistencias`
  ADD CONSTRAINT `fk_asistencias_grupo` FOREIGN KEY (`grupo_id`) REFERENCES `grupos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asistencias_estudiante` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON UPDATE CASCADE;

ALTER TABLE `alertas`
  ADD CONSTRAINT `fk_alertas_estudiante` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_alertas_grupo` FOREIGN KEY (`grupo_id`) REFERENCES `grupos` (`id`) ON UPDATE CASCADE;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
