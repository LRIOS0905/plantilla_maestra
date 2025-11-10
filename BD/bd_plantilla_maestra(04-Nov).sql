-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-11-2025 a las 05:50:41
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
-- Base de datos: `bd_plantilla_maestra`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion`
--

CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `configuracion`
--

INSERT INTO `configuracion` (`id`, `nombre`, `correo`, `telefono`, `direccion`, `logo`, `favicon`, `created_at`, `updated_at`) VALUES
(1, 'SecuryTech', 'admin@correo.com', '50588207826', 'Dirección de prueba', 'logo_eb64aaebc4.jpg', 'favicon_899a7bb207.png', '2025-09-11 16:09:43', '2025-10-28 06:22:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `licencias`
--

CREATE TABLE `licencias` (
  `idlicencia` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `duracion` int(10) UNSIGNED NOT NULL COMMENT 'Duración en días',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Activa, 0=Inactiva',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `licencias`
--

INSERT INTO `licencias` (`idlicencia`, `nombre`, `descripcion`, `duracion`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Licencia de prueba', 'Licencia para probar funcionalidad', 1, 1, '2025-10-25 00:45:57', '2025-10-28 04:40:08'),
(2, 'Licencia basica', 'Licencia basica para probar funcionalidades del sistema de plantilla maestra.', 15, 1, '2025-10-25 11:06:21', '2025-10-25 11:06:21'),
(3, 'Licencia prueba #2', 'Licencia de prueba # 2 para 3 dias', 3, 1, '2025-10-29 17:56:41', '2025-10-29 17:56:41'),
(4, 'Licencia Junior', 'Licencia valida para 3 meses', 90, 1, '2025-10-29 18:37:13', '2025-10-29 18:37:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `licencia_sistema`
--

CREATE TABLE `licencia_sistema` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(250) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_expiracion` date NOT NULL,
  `estado` enum('activa','vencida') DEFAULT 'activa',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `licencia_sistema`
--

INSERT INTO `licencia_sistema` (`id`, `nombre`, `descripcion`, `fecha_inicio`, `fecha_expiracion`, `estado`, `created_at`) VALUES
(1, 'LICENCIA DE PRUEBA', 'Licencia de prueba para probar funciones del sistema', '2025-10-27', '2025-11-07', 'activa', '2025-10-29 23:53:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modulo`
--

CREATE TABLE `modulo` (
  `idmodulo` bigint(20) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_swedish_ci;

--
-- Volcado de datos para la tabla `modulo`
--

INSERT INTO `modulo` (`idmodulo`, `titulo`, `descripcion`, `status`) VALUES
(1, 'Dashboard', 'Modulo principal ', 1),
(2, 'Usuarios', 'Modulos usuarios', 1),
(3, 'Licencias', 'Modulo licencias para admintrar tiempo de uso para el cliente', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos`
--

CREATE TABLE `permisos` (
  `idpermiso` bigint(20) NOT NULL,
  `rolid` bigint(20) NOT NULL,
  `moduloid` bigint(20) NOT NULL,
  `r` int(11) NOT NULL DEFAULT 0,
  `w` int(11) NOT NULL DEFAULT 0,
  `u` int(11) NOT NULL DEFAULT 0,
  `d` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_swedish_ci;

--
-- Volcado de datos para la tabla `permisos`
--

INSERT INTO `permisos` (`idpermiso`, `rolid`, `moduloid`, `r`, `w`, `u`, `d`) VALUES
(138, 2, 1, 1, 0, 0, 0),
(139, 2, 2, 0, 0, 0, 0),
(140, 2, 3, 0, 0, 0, 0),
(141, 3, 1, 1, 1, 0, 0),
(142, 3, 2, 1, 0, 0, 0),
(143, 3, 3, 0, 0, 0, 0),
(144, 1, 1, 1, 1, 1, 1),
(145, 1, 2, 1, 1, 1, 1),
(146, 1, 3, 1, 1, 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `idpersona` bigint(20) NOT NULL,
  `identificacion` varchar(30) DEFAULT NULL,
  `nombres` varchar(80) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `telefono` bigint(20) NOT NULL,
  `email_user` varchar(100) NOT NULL,
  `password` varchar(75) NOT NULL,
  `nit` varchar(20) DEFAULT NULL,
  `nombrefiscal` varchar(80) DEFAULT NULL,
  `direccionfiscal` varchar(100) DEFAULT NULL,
  `token` varchar(100) DEFAULT NULL,
  `rolid` bigint(20) NOT NULL,
  `img_user` varchar(255) NOT NULL,
  `datecreated` datetime NOT NULL DEFAULT current_timestamp(),
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_swedish_ci;

--
-- Volcado de datos para la tabla `persona`
--

INSERT INTO `persona` (`idpersona`, `identificacion`, `nombres`, `apellidos`, `telefono`, `email_user`, `password`, `nit`, `nombrefiscal`, `direccionfiscal`, `token`, `rolid`, `img_user`, `datecreated`, `status`) VALUES
(1, '201-290787-0004L', 'Lenin Vladimir', 'Rios Vasquez', 88207826, 'lenin.rios@securytech.com', '$2y$10$bzltR4RvcOgEM7JBZcbK8OW5esBF7RkmSTB2GB5kYnQVANsoJb2pe', 'NIC2012907870004L', 'SECURYTECH', 'LA VILLA SANDINO, PROYECTO PAZ Y VIDA', '', 1, 'a7bde55e6f6779f55f54.jpg', '2025-09-27 14:32:58', 1),
(2, '201-090589-0000P', 'Ingrid Vanessa', 'Chavez Matus', 83818396, 'ingrid.chavez@info.com', '$2y$10$gHwmL.rh5AN7k9I/iBypxObV5o2MeDFseqZFAzN.feCarRGG4InNG', NULL, NULL, NULL, NULL, 2, 'aae6d235d454f9dfdece.jpg', '2025-09-27 15:05:19', 1),
(3, '201-011219-0003L', 'Nahomi Guadalupe', 'Rios Chavez', 83818396, 'nahomi.rios@info.com', '$2y$10$unclz1iGEhGSvC6fthRaBuw8nwmp1xOg.c8gaQ0.PQcTL0d.sWGee', NULL, NULL, NULL, NULL, 3, 'bae8cd41d1cb73a47466.jpg', '2025-10-23 21:40:06', 1),
(4, '20107045300003J', 'Julia Maria', 'Vasquez Vegas', 86530199, 'julia.maria@gmail.com', '$2y$10$ILPNCV9Qh7KWxx/p3kbMBeqrXw1HMzy129kGQ6NLCOBqsJwfipvkO', NULL, NULL, NULL, NULL, 3, '85e8c165081d749a9ee0.jpg', '2025-10-28 05:15:18', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `idrol` bigint(20) NOT NULL,
  `nombrerol` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_swedish_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`idrol`, `nombrerol`, `descripcion`, `status`) VALUES
(1, 'Administrador', 'Modulo para el administrador del sistema.', 1),
(2, 'Supervisor', 'Rol de supervisor', 1),
(3, 'Contador', 'Rol del contador de la Empresasss', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_licencia`
--

CREATE TABLE `usuario_licencia` (
  `idusuario_licencia` bigint(20) NOT NULL,
  `idusuario` bigint(20) NOT NULL,
  `idlicencia` bigint(20) UNSIGNED NOT NULL,
  `fecha_asignacion` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_expiracion` datetime NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Activa, 0=Inactiva'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario_licencia`
--

INSERT INTO `usuario_licencia` (`idusuario_licencia`, `idusuario`, `idlicencia`, `fecha_asignacion`, `fecha_expiracion`, `status`) VALUES
(2, 2, 2, '2025-10-29 14:23:44', '2025-11-13 00:00:00', 1),
(3, 2, 3, '2025-10-29 14:23:54', '2025-11-01 00:00:00', 1),
(6, 2, 1, '2025-10-29 16:05:11', '2025-10-30 00:00:00', 1),
(7, 2, 4, '2025-10-29 16:05:49', '2026-01-27 00:00:00', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `licencias`
--
ALTER TABLE `licencias`
  ADD PRIMARY KEY (`idlicencia`);

--
-- Indices de la tabla `licencia_sistema`
--
ALTER TABLE `licencia_sistema`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `modulo`
--
ALTER TABLE `modulo`
  ADD PRIMARY KEY (`idmodulo`);

--
-- Indices de la tabla `permisos`
--
ALTER TABLE `permisos`
  ADD PRIMARY KEY (`idpermiso`),
  ADD KEY `rolid` (`rolid`),
  ADD KEY `moduloid` (`moduloid`);

--
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`idpersona`),
  ADD KEY `rolid` (`rolid`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`idrol`);

--
-- Indices de la tabla `usuario_licencia`
--
ALTER TABLE `usuario_licencia`
  ADD PRIMARY KEY (`idusuario_licencia`),
  ADD KEY `fk_usuario` (`idusuario`),
  ADD KEY `fk_licencia` (`idlicencia`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `licencias`
--
ALTER TABLE `licencias`
  MODIFY `idlicencia` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `licencia_sistema`
--
ALTER TABLE `licencia_sistema`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `modulo`
--
ALTER TABLE `modulo`
  MODIFY `idmodulo` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `permisos`
--
ALTER TABLE `permisos`
  MODIFY `idpermiso` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- AUTO_INCREMENT de la tabla `persona`
--
ALTER TABLE `persona`
  MODIFY `idpersona` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `idrol` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuario_licencia`
--
ALTER TABLE `usuario_licencia`
  MODIFY `idusuario_licencia` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `permisos`
--
ALTER TABLE `permisos`
  ADD CONSTRAINT `permisos_ibfk_1` FOREIGN KEY (`rolid`) REFERENCES `rol` (`idrol`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `permisos_ibfk_2` FOREIGN KEY (`moduloid`) REFERENCES `modulo` (`idmodulo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `persona`
--
ALTER TABLE `persona`
  ADD CONSTRAINT `persona_ibfk_1` FOREIGN KEY (`rolid`) REFERENCES `rol` (`idrol`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuario_licencia`
--
ALTER TABLE `usuario_licencia`
  ADD CONSTRAINT `fk_licencia` FOREIGN KEY (`idlicencia`) REFERENCES `licencias` (`idlicencia`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_usuario` FOREIGN KEY (`idusuario`) REFERENCES `persona` (`idpersona`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
