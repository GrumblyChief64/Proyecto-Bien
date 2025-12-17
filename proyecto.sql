-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-12-2025 a las 22:59:01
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
-- Base de datos: `proyecto`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fragmentos`
--

CREATE TABLE `fragmentos` (
  `id_fragmento` int(10) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `ruta_archivo_png` varchar(255) NOT NULL,
  `orden` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `fragmentos`
--

INSERT INTO `fragmentos` (`id_fragmento`, `nombre`, `descripcion`, `ruta_archivo_png`, `orden`) VALUES
(1, 'Prueba dibujo', NULL, 'dibujos/PNG_transparency_demonstration_1.png', 1),
(2, 'Prueba dibujo2', NULL, 'dibujos/PNG_transparency_demonstration_2.png', 2),
(3, 'Prueba dibujo3', NULL, 'dibujos/png.png', 3),
(4, 'Prueba dibujo4', NULL, 'dibujos/png.png', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `progreso`
--

CREATE TABLE `progreso` (
  `id_registro` int(10) NOT NULL,
  `usuario_id` int(10) NOT NULL,
  `fragmento_id` int(10) NOT NULL,
  `fecha_sellado` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `progreso`
--

INSERT INTO `progreso` (`id_registro`, `usuario_id`, `fragmento_id`, `fecha_sellado`) VALUES
(2, 1, 1, '2025-11-13 20:40:26'),
(3, 1, 2, '2025-11-13 21:00:25'),
(5, 1, 3, '2025-11-13 21:05:25'),
(6, 1, 4, '2025-11-14 20:41:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `puntos_nfc`
--

CREATE TABLE `puntos_nfc` (
  `uid_nfc` varchar(50) NOT NULL,
  `fragmento_id` int(10) NOT NULL,
  `nombre_punto` varchar(100) NOT NULL,
  `latitud` decimal(10,8) DEFAULT NULL,
  `longitud` decimal(11,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `puntos_nfc`
--

INSERT INTO `puntos_nfc` (`uid_nfc`, `fragmento_id`, `nombre_punto`, `latitud`, `longitud`) VALUES
('1', 1, 'Prueba1', 40.67400000, -3.97410000),
('2', 2, 'Prueba2', 40.67400320, -3.97411300),
('3', 3, 'Prueba3', 40.77400320, -3.99411300),
('4', 4, 'Prueba4', 41.77400320, -3.49411300);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) NOT NULL,
  `nombre` varchar(40) NOT NULL,
  `email` varchar(100) NOT NULL,
  `fecha_de_registro` varchar(15) NOT NULL,
  `contraseña` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `fecha_de_registro`, `contraseña`) VALUES
(1, 'Jaime', 'leiro2004@gmail.com', '2025-01-13 20:3', '$2y$10$141NBBBYhVPvsox5TsgCk.OQHueEnmiFSzDQZFC7C.DnEc4zbJEye'),
(2, 'Jaime Leiro Albacete', 'portal20041307@gmail.com', '2025-11-25 20:3', '$2y$10$N.7Kpoc0bKGnLyp6PhMPteEXbyoALCd4aUwCtJDgnTv7InoQNK2NO');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `fragmentos`
--
ALTER TABLE `fragmentos`
  ADD PRIMARY KEY (`id_fragmento`),
  ADD UNIQUE KEY `orden` (`orden`);

--
-- Indices de la tabla `progreso`
--
ALTER TABLE `progreso`
  ADD PRIMARY KEY (`id_registro`),
  ADD UNIQUE KEY `uk_usuario_fragmento` (`usuario_id`,`fragmento_id`),
  ADD KEY `fragmento_id` (`fragmento_id`);

--
-- Indices de la tabla `puntos_nfc`
--
ALTER TABLE `puntos_nfc`
  ADD PRIMARY KEY (`uid_nfc`),
  ADD UNIQUE KEY `fragmento_id` (`fragmento_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `fragmentos`
--
ALTER TABLE `fragmentos`
  MODIFY `id_fragmento` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `progreso`
--
ALTER TABLE `progreso`
  MODIFY `id_registro` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `progreso`
--
ALTER TABLE `progreso`
  ADD CONSTRAINT `progreso_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `progreso_ibfk_2` FOREIGN KEY (`fragmento_id`) REFERENCES `fragmentos` (`id_fragmento`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
