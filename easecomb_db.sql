-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-12-2026 a las 03:47:30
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
-- Base de datos: `easecomb_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria`
--

CREATE TABLE `auditoria` (
  `id_log` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `accion` varchar(50) NOT NULL,
  `tabla_afectada` varchar(50) NOT NULL,
  `fecha_hora` datetime DEFAULT current_timestamp(),
  `detalles` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `auditoria`
--

INSERT INTO `auditoria` (`id_log`, `id_usuario`, `accion`, `tabla_afectada`, `fecha_hora`, `detalles`) VALUES
(1, 3, 'UPDATE', 'vehiculo', '2026-12-13 23:00:50', '{\"id\":\"4\",\"antes\":{\"id_vehiculo\":\"4\",\"chapa\":\"B242963\",\"tipo_vehiculo\":\"C\\/Plataforma\",\"capacidad_t\":\"3.50\",\"marca\":\"GAZ\",\"modelo\":\"53\",\"anno\":\"1980\",\"estado_tecnico\":\"Regular\",\"tipo_combustible\":\"Diesel\",\"norma_consumo\":\"4.50\",\"unidad_norma\":\"L\\/100km\",\"id_ueb\":\"3\",\"activo\":\"1\"},\"despues\":{\"chapa\":\"B242963\",\"tipo_vehiculo\":\"C\\/Plataforma\",\"capacidad_t\":\"3.5\",\"marca\":\"GAZ\",\"modelo\":\"53\",\"anno\":\"1980\",\"estado_tecnico\":\"Regular\",\"tipo_combustible\":\"Diesel\",\"norma_consumo\":\"4.5\",\"unidad_norma\":\"L\\/100km\",\"id_ueb\":3,\"activo\":0}}'),
(2, 3, 'DESACTIVAR', 'vehiculo', '2026-12-13 23:01:15', '{\"id\":\"2\",\"chapa\":\"B085286\"}'),
(3, 3, 'DESACTIVAR', 'vehiculo', '2026-12-13 23:01:41', '{\"id\":\"3\",\"chapa\":\"B085072\"}'),
(4, 3, 'DESACTIVAR', 'chofer', '2026-12-13 23:11:55', '{\"id\":\"4\",\"carnet\":\"82040445678\"}'),
(5, 3, 'UPDATE', 'chofer', '2026-12-13 23:12:58', '{\"id\":\"4\",\"antes\":{\"id_chofer\":\"4\",\"nombre_completo\":\"Manuel Tames\",\"carnet_identidad\":\"82040445678\",\"licencia_conduccion\":\"L-456789\",\"id_ueb\":\"4\",\"activo\":\"0\"},\"despues\":{\"nombre_completo\":\"Alberto Figueras Lores\",\"carnet_identidad\":\"82040445678\",\"licencia_conduccion\":\"L-456789\",\"id_ueb\":\"4\",\"activo\":1}}'),
(6, 3, 'LOGOUT', 'usuario', '2026-12-13 23:15:21', '{\"username\":\"admin\"}'),
(7, 1, 'LOGIN', 'usuario', '2026-12-13 23:20:21', '{\"username\":\"admin\"}'),
(8, 1, 'LOGIN', 'usuario', '2026-12-14 09:48:09', '{\"username\":\"admin\"}'),
(9, 1, 'UPDATE', 'chofer', '2026-12-14 09:52:46', '{\"id\":\"4\",\"antes\":{\"id_chofer\":\"4\",\"nombre_completo\":\"Manuel Tames\",\"carnet_identidad\":\"82040445678\",\"licencia_conduccion\":\"L-456789\",\"id_ueb\":\"4\",\"activo\":\"0\"},\"despues\":{\"nombre_completo\":\"Manuel Tames\",\"carnet_identidad\":\"82040445678\",\"licencia_conduccion\":\"L-456789\",\"id_ueb\":\"4\",\"activo\":1}}'),
(10, 1, 'INSERT', 'chofer', '2026-12-14 11:14:46', '{\"id\":5,\"carnet\":\"jhhhhhvhvhvhvhvhvh\"}'),
(11, 1, 'LOGIN', 'usuario', '2026-12-14 16:56:33', '{\"username\":\"admin\"}');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `chofer`
--

CREATE TABLE `chofer` (
  `id_chofer` int(11) NOT NULL,
  `nombre_completo` varchar(150) NOT NULL,
  `carnet_identidad` varchar(20) NOT NULL,
  `licencia_conduccion` varchar(30) DEFAULT NULL,
  `id_ueb` int(11) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `chofer`
--

INSERT INTO `chofer` (`id_chofer`, `nombre_completo`, `carnet_identidad`, `licencia_conduccion`, `id_ueb`, `activo`) VALUES
(1, 'Armando Ramirez Caraballo', '85010112345', 'L-123456', 1, 1),
(2, 'Yarlenis La Rosa Pascual', '88020223456', 'L-234567', 2, 1),
(3, 'Ledieska Fernandez', '90030334567', 'L-345678', 3, 1),
(4, 'Manuel Tames', '82040445678', 'L-456789', 4, 0),
(5, 'Julio Cesar', 'jhhhhhvhvhvhvhvhvh', 'jccgcgcgcg', 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cierre_mensual`
--

CREATE TABLE `cierre_mensual` (
  `id_cierre` int(11) NOT NULL,
  `id_ueb` int(11) NOT NULL,
  `periodo` date NOT NULL,
  `fecha_cierre` datetime NOT NULL DEFAULT current_timestamp(),
  `id_usuario_cierra` int(11) NOT NULL,
  `estado` enum('ABIERTO','CERRADO') DEFAULT 'CERRADO',
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimiento_combustible`
--

CREATE TABLE `movimiento_combustible` (
  `id_movimiento` int(11) NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `id_tarjeta` int(11) NOT NULL,
  `id_tipo_movimiento` int(11) NOT NULL,
  `tipo_combustible` enum('Diesel','Gasolina') NOT NULL,
  `id_chofer` int(11) DEFAULT NULL,
  `id_tarjeta_destino` int(11) DEFAULT NULL,
  `id_viaje` int(11) DEFAULT NULL,
  `litros` decimal(12,2) NOT NULL,
  `importe` decimal(14,2) NOT NULL,
  `kilometros_recorridos` decimal(10,2) DEFAULT NULL,
  `numero_viajes` int(11) DEFAULT 0,
  `carga_transportada_t` decimal(10,2) DEFAULT 0.00,
  `estado` enum('PENDIENTE','APROBADO','RECHAZADO') DEFAULT 'PENDIENTE',
  `id_usuario_registra` int(11) NOT NULL,
  `id_usuario_aprueba` int(11) DEFAULT NULL,
  `fecha_aprobacion` datetime DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `precio_combustible`
--

CREATE TABLE `precio_combustible` (
  `id_precio` int(11) NOT NULL,
  `tipo_combustible` enum('Diesel','Gasolina') NOT NULL,
  `precio_litro` decimal(12,2) NOT NULL,
  `fecha_vigencia` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `precio_combustible`
--

INSERT INTO `precio_combustible` (`id_precio`, `tipo_combustible`, `precio_litro`, `fecha_vigencia`) VALUES
(1, 'Diesel', 13.90, '2026-01-01'),
(2, 'Gasolina', 16.40, '2026-01-01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL,
  `nivel_permiso` int(11) NOT NULL DEFAULT 0 COMMENT 'Nivel jerárquico: 100=Admin, 90=DirGeneral, 80=DirTécnico, 70=Especialista'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `nombre_rol`, `nivel_permiso`) VALUES
(1, 'Administrador', 100),
(2, 'Especialista', 70),
(3, 'Director Técnico', 80),
(4, 'Director General', 90);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tarjeta`
--

CREATE TABLE `tarjeta` (
  `id_tarjeta` int(11) NOT NULL,
  `numero_tarjeta` varchar(30) NOT NULL,
  `id_vehiculo` int(11) NOT NULL,
  `id_ueb` int(11) NOT NULL,
  `estado` enum('ACTIVA','INACTIVA','EXTRAVIADA') DEFAULT 'ACTIVA',
  `saldo_litros` decimal(12,2) DEFAULT 0.00,
  `saldo_importe` decimal(14,2) DEFAULT 0.00,
  `tarjeta_activa` tinyint(4) GENERATED ALWAYS AS (case when `estado` = 'ACTIVA' then 1 else NULL end) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_movimiento`
--

CREATE TABLE `tipo_movimiento` (
  `id_tipo_movimiento` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_movimiento`
--

INSERT INTO `tipo_movimiento` (`id_tipo_movimiento`, `nombre`) VALUES
(2, 'Consumo'),
(1, 'Entrada FINCIMEX'),
(3, 'Transferencia');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ueb`
--

CREATE TABLE `ueb` (
  `id_ueb` int(11) NOT NULL,
  `nombre_ueb` varchar(100) NOT NULL,
  `codigo_reeup` varchar(30) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ueb`
--

INSERT INTO `ueb` (`id_ueb`, `nombre_ueb`, `codigo_reeup`, `activo`) VALUES
(1, 'UEB Construcción No. 1', '324-1-14290-01', 1),
(2, 'UEB Construcción No. 2', '324-1-14290-02', 1),
(3, 'UEB Comercial', '324-1-14290-03', 1),
(4, 'Dirección', '324-1-14290-04', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `id_ueb` int(11) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre_usuario`, `contrasena`, `id_rol`, `id_ueb`, `activo`) VALUES
(1, 'admin', '$2y$10$L3AHgbsq0edEsiROEZty2uQ3746LNA1dnzZmQ/lNqNHmrm5GulYDS', 1, NULL, 1),
(2, 'yherrera', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS5.B0aVX2lV3Yv5x6c2k8fN9zK', 2, NULL, 1),
(3, 'brodriguez', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS5.B0aVX2lV3Yv5x6c2k8fN9zK', 3, NULL, 1),
(4, 'director', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS5.B0aVX2lV3Yv5x6c2k8fN9zK', 4, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculo`
--

CREATE TABLE `vehiculo` (
  `id_vehiculo` int(11) NOT NULL,
  `chapa` varchar(15) NOT NULL,
  `tipo_vehiculo` varchar(50) DEFAULT NULL,
  `capacidad_t` decimal(10,2) DEFAULT NULL,
  `marca` varchar(50) DEFAULT NULL,
  `modelo` varchar(50) DEFAULT NULL,
  `anno` year(4) DEFAULT NULL,
  `estado_tecnico` enum('Bueno','Regular','Malo') DEFAULT 'Regular',
  `tipo_combustible` enum('Diesel','Gasolina') NOT NULL,
  `norma_consumo` decimal(10,2) NOT NULL,
  `unidad_norma` enum('L/100km','L/h') DEFAULT 'L/100km',
  `id_ueb` int(11) NOT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vehiculo`
--

INSERT INTO `vehiculo` (`id_vehiculo`, `chapa`, `tipo_vehiculo`, `capacidad_t`, `marca`, `modelo`, `anno`, `estado_tecnico`, `tipo_combustible`, `norma_consumo`, `unidad_norma`, `id_ueb`, `activo`) VALUES
(1, 'B001547', 'C/Volteo', 4.00, 'ZIL', '130', '1989', 'Regular', 'Diesel', 3.80, 'L/100km', 2, 1),
(2, 'B085286', 'C/Plataforma', 6.00, 'ZIL', '130', '1989', 'Malo', 'Diesel', 4.50, 'L/100km', 1, 0),
(3, 'B085072', 'C/Volteo', 5.00, 'ZIL', '130', '1989', 'Malo', 'Diesel', 4.50, 'L/100km', 1, 0),
(4, 'B242963', 'C/Plataforma', 3.50, 'GAZ', '53', '1980', 'Regular', 'Diesel', 4.50, 'L/100km', 3, 1),
(5, 'B043927', 'C/Plataforma', 3.50, 'AVIA', '31', '1986', 'Bueno', 'Diesel', 4.50, 'L/100km', 3, 1),
(6, 'B061633', 'C/Plataforma', 5.00, 'Pegaso', '6030', '1989', 'Regular', 'Diesel', 2.50, 'L/100km', 1, 1),
(7, 'B200139', 'C/Plataforma', 10.00, 'ZIL', '130', '1974', 'Bueno', 'Diesel', 4.00, 'L/100km', 3, 1),
(8, 'B209650', 'C/Plataforma', 5.00, 'ZIL', '130', '1999', 'Bueno', 'Diesel', 4.00, 'L/100km', 2, 1),
(9, 'B043480', 'C/Plataforma', 10.00, 'LIAZ', '100', '1982', 'Regular', 'Diesel', 2.00, 'L/100km', 1, 1),
(10, 'B043734', 'C/Plataforma', 5.00, 'KrAZ', '255', '1985', 'Regular', 'Gasolina', 16.40, 'L/100km', 1, 1),
(11, 'B062064', 'C/Volteo', 5.00, 'ZIL', '130', '1990', 'Regular', 'Diesel', 13.90, 'L/100km', 3, 1),
(12, 'B061634', 'C/Plataforma', 3.50, 'GAZ', '53', '1985', 'Regular', 'Gasolina', 16.40, 'L/100km', 4, 1),
(13, 'B001437', 'C/Volteo', 5.00, 'ZIL', '130', '1988', 'Regular', 'Gasolina', 16.40, 'L/100km', 4, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viaje`
--

CREATE TABLE `viaje` (
  `id_viaje` int(11) NOT NULL,
  `id_vehiculo` int(11) NOT NULL,
  `id_chofer` int(11) DEFAULT NULL,
  `id_ueb` int(11) NOT NULL,
  `fecha_salida` datetime NOT NULL,
  `fecha_llegada` datetime DEFAULT NULL,
  `origen` varchar(150) NOT NULL,
  `destino` varchar(150) NOT NULL,
  `municipio_origen` varchar(100) DEFAULT NULL,
  `municipio_destino` varchar(100) DEFAULT NULL,
  `carga_transportada_t` decimal(10,2) DEFAULT 0.00,
  `kilometros_recorridos` decimal(10,2) DEFAULT 0.00,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `fk_auditoria_usuario` (`id_usuario`),
  ADD KEY `idx_aud_fecha` (`fecha_hora`);

--
-- Indices de la tabla `chofer`
--
ALTER TABLE `chofer`
  ADD PRIMARY KEY (`id_chofer`),
  ADD UNIQUE KEY `carnet_identidad` (`carnet_identidad`),
  ADD KEY `fk_chofer_ueb` (`id_ueb`);

--
-- Indices de la tabla `cierre_mensual`
--
ALTER TABLE `cierre_mensual`
  ADD PRIMARY KEY (`id_cierre`),
  ADD UNIQUE KEY `uk_ueb_periodo` (`id_ueb`,`periodo`),
  ADD KEY `fk_cierre_usuario` (`id_usuario_cierra`);

--
-- Indices de la tabla `movimiento_combustible`
--
ALTER TABLE `movimiento_combustible`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `fk_mov_tipo` (`id_tipo_movimiento`),
  ADD KEY `fk_mov_chofer` (`id_chofer`),
  ADD KEY `fk_mov_tarjeta_dest` (`id_tarjeta_destino`),
  ADD UNIQUE KEY `uk_mov_viaje` (`id_viaje`),
  ADD KEY `fk_mov_user_reg` (`id_usuario_registra`),
  ADD KEY `fk_mov_user_apr` (`id_usuario_aprueba`),
  ADD KEY `idx_mov_fecha` (`fecha_hora`),
  ADD KEY `idx_mov_estado` (`estado`),
  ADD KEY `idx_mov_tarjeta` (`id_tarjeta`);

--
-- Indices de la tabla `precio_combustible`
--
ALTER TABLE `precio_combustible`
  ADD PRIMARY KEY (`id_precio`),
  ADD UNIQUE KEY `uk_tipo_fecha` (`tipo_combustible`,`fecha_vigencia`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `nombre_rol` (`nombre_rol`);

--
-- Indices de la tabla `tarjeta`
--
ALTER TABLE `tarjeta`
  ADD PRIMARY KEY (`id_tarjeta`),
  ADD UNIQUE KEY `numero_tarjeta` (`numero_tarjeta`),
  ADD UNIQUE KEY `uk_vehiculo_tarjeta_activa` (`id_vehiculo`,`tarjeta_activa`),
  ADD KEY `fk_tarjeta_ueb` (`id_ueb`);

--
-- Indices de la tabla `tipo_movimiento`
--
ALTER TABLE `tipo_movimiento`
  ADD PRIMARY KEY (`id_tipo_movimiento`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `ueb`
--
ALTER TABLE `ueb`
  ADD PRIMARY KEY (`id_ueb`),
  ADD UNIQUE KEY `codigo_reeup` (`codigo_reeup`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`),
  ADD KEY `fk_usuario_rol` (`id_rol`),
  ADD KEY `fk_usuario_ueb` (`id_ueb`);

--
-- Indices de la tabla `vehiculo`
--
ALTER TABLE `vehiculo`
  ADD PRIMARY KEY (`id_vehiculo`),
  ADD UNIQUE KEY `chapa` (`chapa`),
  ADD KEY `fk_vehiculo_ueb` (`id_ueb`);

--
-- Indices de la tabla `viaje`
--
ALTER TABLE `viaje`
  ADD PRIMARY KEY (`id_viaje`),
  ADD KEY `fk_viaje_vehiculo` (`id_vehiculo`),
  ADD KEY `fk_viaje_chofer` (`id_chofer`),
  ADD KEY `fk_viaje_ueb` (`id_ueb`),
  ADD KEY `idx_viaje_fecha` (`fecha_salida`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `chofer`
--
ALTER TABLE `chofer`
  MODIFY `id_chofer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `cierre_mensual`
--
ALTER TABLE `cierre_mensual`
  MODIFY `id_cierre` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimiento_combustible`
--
ALTER TABLE `movimiento_combustible`
  MODIFY `id_movimiento` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `precio_combustible`
--
ALTER TABLE `precio_combustible`
  MODIFY `id_precio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tarjeta`
--
ALTER TABLE `tarjeta`
  MODIFY `id_tarjeta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tipo_movimiento`
--
ALTER TABLE `tipo_movimiento`
  MODIFY `id_tipo_movimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ueb`
--
ALTER TABLE `ueb`
  MODIFY `id_ueb` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `vehiculo`
--
ALTER TABLE `vehiculo`
  MODIFY `id_vehiculo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `viaje`
--
ALTER TABLE `viaje`
  MODIFY `id_viaje` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `auditoria`
--
ALTER TABLE `auditoria`
  ADD CONSTRAINT `fk_auditoria_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `chofer`
--
ALTER TABLE `chofer`
  ADD CONSTRAINT `fk_chofer_ueb` FOREIGN KEY (`id_ueb`) REFERENCES `ueb` (`id_ueb`);

--
-- Filtros para la tabla `cierre_mensual`
--
ALTER TABLE `cierre_mensual`
  ADD CONSTRAINT `fk_cierre_ueb` FOREIGN KEY (`id_ueb`) REFERENCES `ueb` (`id_ueb`),
  ADD CONSTRAINT `fk_cierre_usuario` FOREIGN KEY (`id_usuario_cierra`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `movimiento_combustible`
--
ALTER TABLE `movimiento_combustible`
  ADD CONSTRAINT `fk_mov_chofer` FOREIGN KEY (`id_chofer`) REFERENCES `chofer` (`id_chofer`),
  ADD CONSTRAINT `fk_mov_tarjeta` FOREIGN KEY (`id_tarjeta`) REFERENCES `tarjeta` (`id_tarjeta`),
  ADD CONSTRAINT `fk_mov_tarjeta_dest` FOREIGN KEY (`id_tarjeta_destino`) REFERENCES `tarjeta` (`id_tarjeta`),
  ADD CONSTRAINT `fk_mov_viaje` FOREIGN KEY (`id_viaje`) REFERENCES `viaje` (`id_viaje`),
  ADD CONSTRAINT `fk_mov_tipo` FOREIGN KEY (`id_tipo_movimiento`) REFERENCES `tipo_movimiento` (`id_tipo_movimiento`),
  ADD CONSTRAINT `fk_mov_user_apr` FOREIGN KEY (`id_usuario_aprueba`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `fk_mov_user_reg` FOREIGN KEY (`id_usuario_registra`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `tarjeta`
--
ALTER TABLE `tarjeta`
  ADD CONSTRAINT `fk_tarjeta_ueb` FOREIGN KEY (`id_ueb`) REFERENCES `ueb` (`id_ueb`),
  ADD CONSTRAINT `fk_tarjeta_vehiculo` FOREIGN KEY (`id_vehiculo`) REFERENCES `vehiculo` (`id_vehiculo`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`),
  ADD CONSTRAINT `fk_usuario_ueb` FOREIGN KEY (`id_ueb`) REFERENCES `ueb` (`id_ueb`);

--
-- Filtros para la tabla `vehiculo`
--
ALTER TABLE `vehiculo`
  ADD CONSTRAINT `fk_vehiculo_ueb` FOREIGN KEY (`id_ueb`) REFERENCES `ueb` (`id_ueb`);

--
-- Filtros para la tabla `viaje`
--
ALTER TABLE `viaje`
  ADD CONSTRAINT `fk_viaje_chofer` FOREIGN KEY (`id_chofer`) REFERENCES `chofer` (`id_chofer`),
  ADD CONSTRAINT `fk_viaje_ueb` FOREIGN KEY (`id_ueb`) REFERENCES `ueb` (`id_ueb`),
  ADD CONSTRAINT `fk_viaje_vehiculo` FOREIGN KEY (`id_vehiculo`) REFERENCES `vehiculo` (`id_vehiculo`);

-- ============================================================
-- ACTUALIZACIÓN: autorizaciones y desvinculación de tarjetas
-- Los viajes preexistentes se conservan como históricos autorizados.
-- ============================================================
ALTER TABLE tarjeta
    MODIFY COLUMN id_vehiculo INT(11) NULL;

ALTER TABLE viaje
    ADD COLUMN estado_autorizacion ENUM('PENDIENTE','APROBADO','RECHAZADO') NOT NULL DEFAULT 'PENDIENTE' AFTER observaciones,
    ADD COLUMN id_usuario_registra INT(11) NULL AFTER estado_autorizacion,
    ADD COLUMN id_usuario_autoriza INT(11) NULL AFTER id_usuario_registra,
    ADD COLUMN fecha_autorizacion DATETIME NULL AFTER id_usuario_autoriza,
    ADD COLUMN motivo_rechazo VARCHAR(1000) NULL AFTER fecha_autorizacion,
    ADD KEY idx_viaje_autorizacion (estado_autorizacion),
    ADD KEY fk_viaje_usuario_registra (id_usuario_registra),
    ADD KEY fk_viaje_usuario_autoriza (id_usuario_autoriza),
    ADD CONSTRAINT fk_viaje_usuario_registra FOREIGN KEY (id_usuario_registra) REFERENCES usuario(id_usuario),
    ADD CONSTRAINT fk_viaje_usuario_autoriza FOREIGN KEY (id_usuario_autoriza) REFERENCES usuario(id_usuario);

UPDATE viaje SET estado_autorizacion='APROBADO';

ALTER TABLE movimiento_combustible
    ADD COLUMN id_vehiculo INT(11) NULL AFTER id_tarjeta,
    ADD KEY fk_mov_vehiculo (id_vehiculo),
    ADD CONSTRAINT fk_mov_vehiculo FOREIGN KEY (id_vehiculo) REFERENCES vehiculo(id_vehiculo);

UPDATE movimiento_combustible m
INNER JOIN tarjeta t ON t.id_tarjeta=m.id_tarjeta
SET m.id_vehiculo=t.id_vehiculo
WHERE m.id_vehiculo IS NULL;

CREATE TABLE solicitud_desvinculacion_tarjeta (
    id_solicitud INT(11) NOT NULL AUTO_INCREMENT,
    id_tarjeta INT(11) NOT NULL,
    id_vehiculo INT(11) NOT NULL,
    motivo ENUM('VENCIMIENTO','EXTRAVIO','DECISION_EMPRESA','OTRO') NOT NULL,
    detalle TEXT NOT NULL,
    estado ENUM('PENDIENTE','APROBADA','RECHAZADA') NOT NULL DEFAULT 'PENDIENTE',
    id_usuario_solicita INT(11) NOT NULL,
    fecha_solicitud DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP(),
    id_usuario_aprueba INT(11) NULL,
    fecha_aprobacion DATETIME NULL,
    observaciones_aprobacion TEXT NULL,
    PRIMARY KEY (id_solicitud),
    KEY idx_solicitud_tarjeta_estado (id_tarjeta, estado),
    KEY idx_solicitud_estado_fecha (estado, fecha_solicitud),
    KEY fk_solicitud_vehiculo (id_vehiculo),
    KEY fk_solicitud_usuario_solicita (id_usuario_solicita),
    KEY fk_solicitud_usuario_aprueba (id_usuario_aprueba),
    CONSTRAINT fk_solicitud_tarjeta FOREIGN KEY (id_tarjeta) REFERENCES tarjeta(id_tarjeta),
    CONSTRAINT fk_solicitud_vehiculo FOREIGN KEY (id_vehiculo) REFERENCES vehiculo(id_vehiculo),
    CONSTRAINT fk_solicitud_usuario_solicita FOREIGN KEY (id_usuario_solicita) REFERENCES usuario(id_usuario),
    CONSTRAINT fk_solicitud_usuario_aprueba FOREIGN KEY (id_usuario_aprueba) REFERENCES usuario(id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
