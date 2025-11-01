-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-10-2025 a las 18:23:20
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `saaf`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `activos_fijos`
--

CREATE TABLE `activos_fijos` (
  `id` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `nombre_responsable` varchar(150) NOT NULL,
  `nombre_activo` varchar(150) NOT NULL,
  `fecha_asignacion` date DEFAULT NULL,
  `fecha_revision` date DEFAULT NULL,
  `fecha_baja` date DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `ubicacion` varchar(100) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `activos_fijos`
--

INSERT INTO `activos_fijos` (`id`, `id_cliente`, `nombre_responsable`, `nombre_activo`, `fecha_asignacion`, `fecha_revision`, `fecha_baja`, `estado`, `ubicacion`, `observaciones`, `activo`) VALUES
(2, 79456321, 'julio cesar hernandez', 'toshiba blanco', '2025-10-21', '2025-10-21', '0000-00-00', 'Mantenimiento ', 'oficina', 'ecxelentes condiciones', 1),
(3, 102345689, 'alejandra perez ', 'pc', '2025-10-21', '2025-10-21', '0000-00-00', 'En mantenimiento', 'oficina psicologia ', 'ecxente estado ', 0),
(4, 4, 'camilo', 'camio', '2025-10-21', '0000-00-00', '0000-00-00', 'Activo', 'bogota dc', 'l', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre_usuario` varchar(100) NOT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('Administrador','Técnico','Consulta') DEFAULT 'Consulta',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre_usuario`, `correo`, `contrasena`, `rol`, `fecha_registro`) VALUES
(1, 'julio hernandez', 'julio25@gmail.com', '$2y$10$XwCRLcsEHvxpQFIYIGsWNOyxKcPGMhtfCyW0f1EQr7T/nHMxn9ADK', 'Administrador', '2025-10-21 16:12:12'),
(2, 'camilo bermudez', 'elpepito@gmail.com', '$2y$10$63JzcWCNufsLqdjjcwDMN.UhFj2tkjViDloEGlsRgf03alpyZxu4S', 'Administrador', '2025-10-21 22:50:32');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `activos_fijos`
--
ALTER TABLE `activos_fijos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `activos_fijos`
--
ALTER TABLE `activos_fijos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
