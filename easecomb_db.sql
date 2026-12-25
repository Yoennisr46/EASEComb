-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-12-2026 a las 09:35:49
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

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_aprobar_movimiento` (IN `p_id` BIGINT, IN `p_usuario` INT)   BEGIN
    DECLARE v_rol VARCHAR(50);
    DECLARE v_grupo CHAR(36);
    SELECT r.nombre_rol INTO v_rol FROM usuario u JOIN rol r USING (id_rol)
     WHERE u.id_usuario = p_usuario AND u.activo = TRUE;
    IF v_rol IS NULL OR v_rol <> 'Director General' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo el Director General puede aprobar';
    END IF;
    SELECT grupo_transferencia INTO v_grupo FROM movimiento_combustible WHERE id_movimiento = p_id;

    START TRANSACTION;
    IF v_grupo IS NULL THEN
        UPDATE movimiento_combustible SET estado = 'APROBADO', id_usuario_aprueba = p_usuario
         WHERE id_movimiento = p_id AND estado = 'PENDIENTE';
    ELSE
        UPDATE movimiento_combustible m JOIN tipo_movimiento t USING (id_tipo_movimiento)
           SET m.estado = 'APROBADO', m.id_usuario_aprueba = p_usuario
         WHERE m.grupo_transferencia = v_grupo AND m.estado = 'PENDIENTE' AND t.efecto = 'RESTA';
        UPDATE movimiento_combustible m JOIN tipo_movimiento t USING (id_tipo_movimiento)
           SET m.estado = 'APROBADO', m.id_usuario_aprueba = p_usuario
         WHERE m.grupo_transferencia = v_grupo AND m.estado = 'PENDIENTE' AND t.efecto = 'SUMA';
    END IF;
    COMMIT;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_cerrar_periodo` (IN `p_ueb` INT, IN `p_periodo` DATE, IN `p_usuario` INT)   BEGIN
    DECLARE v_ini DATE;
    DECLARE v_fin DATE;
    DECLARE v_id INT;
    SET v_ini = DATE_FORMAT(p_periodo, '%Y-%m-01');
    SET v_fin = DATE_ADD(v_ini, INTERVAL 1 MONTH);

    IF EXISTS (SELECT 1 FROM cierre_mensual WHERE id_ueb = p_ueb AND periodo = v_ini) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El período ya fue cerrado';
    END IF;
    IF EXISTS (SELECT 1 FROM movimiento_combustible
                WHERE id_ueb = p_ueb AND estado = 'PENDIENTE'
                  AND fecha_hora >= v_ini AND fecha_hora < v_fin) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Hay movimientos PENDIENTES en el período';
    END IF;

    START TRANSACTION;
    INSERT INTO cierre_mensual (id_ueb, periodo, estado, id_usuario_cierra)
    VALUES (p_ueb, v_ini, 'ABIERTO', p_usuario);
    SET v_id = LAST_INSERT_ID();

    INSERT INTO cierre_tarjeta
    SELECT v_id, x.id_tarjeta, x.saldo_ini, x.ent_carga, x.ent_transf, x.sal_transf, x.consumo,
           x.saldo_ini + x.ent_carga + x.ent_transf - x.sal_transf - x.consumo, x.litros_consumo
      FROM (
        SELECT m.id_tarjeta,
          -- saldo inicial = todo lo aprobado antes del mes, de la UEB
          COALESCE(SUM(CASE WHEN m.fecha_hora < v_ini THEN IF(t.efecto='SUMA', m.importe, -m.importe) END), 0) AS saldo_ini,
          COALESCE(SUM(CASE WHEN m.fecha_hora >= v_ini AND t.codigo IN ('ENTRADA_CARGA','AJUSTE_POSITIVO') THEN m.importe END), 0) AS ent_carga,
          COALESCE(SUM(CASE WHEN m.fecha_hora >= v_ini AND t.codigo = 'TRANSFERENCIA_ENTRADA' THEN m.importe END), 0) AS ent_transf,
          COALESCE(SUM(CASE WHEN m.fecha_hora >= v_ini AND t.codigo = 'TRANSFERENCIA_SALIDA'  THEN m.importe END), 0) AS sal_transf,
          COALESCE(SUM(CASE WHEN m.fecha_hora >= v_ini AND t.codigo IN ('CONSUMO','AJUSTE_NEGATIVO') THEN m.importe END), 0) AS consumo,
          COALESCE(SUM(CASE WHEN m.fecha_hora >= v_ini AND t.codigo = 'CONSUMO' THEN m.litros END), 0) AS litros_consumo
          FROM movimiento_combustible m JOIN tipo_movimiento t USING (id_tipo_movimiento)
         WHERE m.id_ueb = p_ueb AND m.estado = 'APROBADO' AND m.fecha_hora < v_fin
         GROUP BY m.id_tarjeta
      ) x;

    UPDATE cierre_mensual SET estado = 'CERRADO', fecha_cierre = NOW() WHERE id_cierre = v_id;
    INSERT INTO auditoria (id_usuario, accion, tabla_afectada, id_registro, detalles)
    VALUES (p_usuario, 'CERRAR', 'cierre_mensual', v_id, JSON_OBJECT('ueb', p_ueb, 'periodo', v_ini));
    COMMIT;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_registrar_transferencia` (IN `p_origen` INT, IN `p_destino` INT, IN `p_importe` DECIMAL(14,2), IN `p_fecha` DATETIME, IN `p_usuario` INT, IN `p_obs` TEXT)   BEGIN
    DECLARE v_grupo CHAR(36);
    DECLARE v_t_sal INT;
    DECLARE v_t_ent INT;
    DECLARE v_c1 VARCHAR(20);
    DECLARE v_c2 VARCHAR(20);

    IF p_origen = p_destino THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Origen y destino deben ser tarjetas distintas';
    END IF;
    SELECT v.tipo_combustible INTO v_c1 FROM tarjeta t JOIN vehiculo v USING (id_vehiculo) WHERE t.id_tarjeta = p_origen;
    SELECT v.tipo_combustible INTO v_c2 FROM tarjeta t JOIN vehiculo v USING (id_vehiculo) WHERE t.id_tarjeta = p_destino;
    IF v_c1 <> v_c2 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede transferir entre combustibles distintos';
    END IF;

    SET v_grupo = UUID();
    SELECT id_tipo_movimiento INTO v_t_sal FROM tipo_movimiento WHERE codigo = 'TRANSFERENCIA_SALIDA';
    SELECT id_tipo_movimiento INTO v_t_ent FROM tipo_movimiento WHERE codigo = 'TRANSFERENCIA_ENTRADA';

    START TRANSACTION;
    INSERT INTO movimiento_combustible (fecha_hora, id_tarjeta, id_tipo_movimiento, importe,
                                        grupo_transferencia, id_usuario_registra, observaciones)
    VALUES (p_fecha, p_origen,  v_t_sal, p_importe, v_grupo, p_usuario, p_obs);
    INSERT INTO movimiento_combustible (fecha_hora, id_tarjeta, id_tipo_movimiento, importe,
                                        grupo_transferencia, id_usuario_registra, observaciones)
    VALUES (p_fecha, p_destino, v_t_ent, p_importe, v_grupo, p_usuario, p_obs);
    COMMIT;
END$$

--
-- Funciones
--
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_periodo_cerrado` (`p_ueb` INT, `p_fecha` DATE) RETURNS TINYINT(1) READS SQL DATA BEGIN
    RETURN EXISTS (SELECT 1 FROM cierre_mensual
                    WHERE id_ueb = p_ueb
                      AND periodo = DATE_FORMAT(p_fecha, '%Y-%m-01')
                      AND estado = 'CERRADO');
END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `fn_precio_vigente` (`p_tipo` VARCHAR(20), `p_fecha` DATE) RETURNS DECIMAL(10,2) READS SQL DATA BEGIN
    DECLARE v_precio DECIMAL(10,2);
    SELECT precio_litro INTO v_precio
      FROM precio_combustible
     WHERE tipo_combustible = p_tipo AND fecha_vigencia <= p_fecha
     ORDER BY fecha_vigencia DESC LIMIT 1;
    RETURN v_precio;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria`
--

CREATE TABLE `auditoria` (
  `id_log` bigint(20) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `accion` varchar(50) NOT NULL,
  `tabla_afectada` varchar(50) NOT NULL,
  `fecha_hora` datetime NOT NULL DEFAULT current_timestamp(),
  `detalles` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `auditoria`
--

INSERT INTO `auditoria` (`id_log`, `id_usuario`, `accion`, `tabla_afectada`, `fecha_hora`, `detalles`) VALUES
(1, 1, 'LOGOUT', 'usuario', '2026-12-23 04:07:15', '{\"username\":\"admin\"}'),
(2, 1, 'LOGIN', 'usuario', '2026-12-23 04:34:28', '{\"username\":\"admin\"}');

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
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `chofer`
--

INSERT INTO `chofer` (`id_chofer`, `nombre_completo`, `carnet_identidad`, `licencia_conduccion`, `id_ueb`, `activo`) VALUES
(1, 'Armando Ramirez Caraballo', '85010112345', 'L-123456', 1, 1),
(2, 'Yarlenis La Rosa Pascual', '88020223456', 'L-234567', 2, 1),
(3, 'Ledieska Fernandez', '90030334567', 'L-345678', 3, 1),
(4, 'Manuel Tames', '82040445678', 'L-456789', 4, 1);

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
  `estado` enum('ABIERTO','CERRADO') NOT NULL DEFAULT 'CERRADO',
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimiento_combustible`
--

CREATE TABLE `movimiento_combustible` (
  `id_movimiento` bigint(20) NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `id_tarjeta` int(11) NOT NULL,
  `id_tipo_movimiento` int(11) NOT NULL,
  `id_chofer` int(11) DEFAULT NULL,
  `id_tarjeta_destino` int(11) DEFAULT NULL,
  `litros` decimal(14,4) NOT NULL,
  `importe` decimal(14,2) NOT NULL,
  `kilometros_recorridos` decimal(10,2) DEFAULT NULL,
  `numero_viajes` int(11) NOT NULL DEFAULT 0,
  `carga_transportada_t` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado` enum('PENDIENTE','APROBADO','RECHAZADO') NOT NULL DEFAULT 'PENDIENTE',
  `id_usuario_registra` int(11) NOT NULL,
  `id_usuario_aprueba` int(11) DEFAULT NULL,
  `fecha_aprobacion` datetime DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `precio_combustible`
--

CREATE TABLE `precio_combustible` (
  `id_precio` int(11) NOT NULL,
  `tipo_combustible` enum('Diesel','Gasolina') NOT NULL,
  `precio_litro` decimal(10,2) NOT NULL,
  `fecha_vigencia` date NOT NULL
) ;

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
  `nivel_permiso` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `estado` enum('ACTIVA','INACTIVA','EXTRAVIADA') NOT NULL DEFAULT 'ACTIVA',
  `saldo_litros` decimal(14,4) NOT NULL DEFAULT 0.0000,
  `saldo_importe` decimal(14,2) NOT NULL DEFAULT 0.00,
  `tarjeta_activa` tinyint(4) GENERATED ALWAYS AS (case when `estado` = 'ACTIVA' then 1 else NULL end) STORED
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_movimiento`
--

CREATE TABLE `tipo_movimiento` (
  `id_tipo_movimiento` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre_usuario`, `contrasena`, `id_rol`, `id_ueb`, `activo`) VALUES
(1, 'admin', '$2y$10$fuZCE.pTjzp8lFALY.upN.ztomc1/woCA3fXcFqqZuAAUKeSFy9BK', 1, NULL, 1),
(2, 'yherrera', '$2y$12$E/M7rs4GI1F.HcP9c2n7Yu30TjOAHDKizAra9KBWRiyYdFEJAmsUW', 2, NULL, 1),
(3, 'brodriguez', '$2y$12$E/M7rs4GI1F.HcP9c2n7Yu30TjOAHDKizAra9KBWRiyYdFEJAmsUW', 3, NULL, 1),
(4, 'director', '$2y$12$E/M7rs4GI1F.HcP9c2n7Yu30TjOAHDKizAra9KBWRiyYdFEJAmsUW', 4, NULL, 1);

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
  `estado_tecnico` enum('Bueno','Regular','Malo') NOT NULL DEFAULT 'Regular',
  `tipo_combustible` enum('Diesel','Gasolina') NOT NULL,
  `norma_consumo` decimal(10,2) NOT NULL,
  `unidad_norma` enum('L/100km','L/h') NOT NULL DEFAULT 'L/100km',
  `id_ueb` int(11) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ;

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
  `carga_transportada_t` decimal(10,2) NOT NULL DEFAULT 0.00,
  `kilometros_recorridos` decimal(10,2) NOT NULL DEFAULT 0.00,
  `observaciones` text DEFAULT NULL
) ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `idx_aud_fecha` (`fecha_hora`),
  ADD KEY `idx_aud_tabla_fecha` (`tabla_afectada`,`fecha_hora`),
  ADD KEY `idx_aud_usuario_fecha` (`id_usuario`,`fecha_hora`);

--
-- Indices de la tabla `chofer`
--
ALTER TABLE `chofer`
  ADD PRIMARY KEY (`id_chofer`),
  ADD UNIQUE KEY `uk_chofer_ci` (`carnet_identidad`),
  ADD KEY `idx_chofer_ueb` (`id_ueb`);

--
-- Indices de la tabla `cierre_mensual`
--
ALTER TABLE `cierre_mensual`
  ADD PRIMARY KEY (`id_cierre`),
  ADD UNIQUE KEY `uk_cierre_ueb_periodo` (`id_ueb`,`periodo`),
  ADD KEY `idx_cierre_fecha` (`fecha_cierre`),
  ADD KEY `fk_cierre_usuario` (`id_usuario_cierra`);

--
-- Indices de la tabla `movimiento_combustible`
--
ALTER TABLE `movimiento_combustible`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `idx_mov_fecha` (`fecha_hora`),
  ADD KEY `idx_mov_estado_fecha` (`estado`,`fecha_hora`),
  ADD KEY `idx_mov_tarjeta_fecha` (`id_tarjeta`,`fecha_hora`),
  ADD KEY `idx_mov_tipo` (`id_tipo_movimiento`),
  ADD KEY `idx_mov_chofer` (`id_chofer`),
  ADD KEY `idx_mov_tarjeta_destino` (`id_tarjeta_destino`),
  ADD KEY `idx_mov_usuario_registra` (`id_usuario_registra`),
  ADD KEY `idx_mov_usuario_aprueba` (`id_usuario_aprueba`);

--
-- Indices de la tabla `precio_combustible`
--
ALTER TABLE `precio_combustible`
  ADD PRIMARY KEY (`id_precio`),
  ADD UNIQUE KEY `uk_precio_tipo_fecha` (`tipo_combustible`,`fecha_vigencia`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `uk_rol_nombre` (`nombre_rol`);

--
-- Indices de la tabla `tarjeta`
--
ALTER TABLE `tarjeta`
  ADD PRIMARY KEY (`id_tarjeta`),
  ADD UNIQUE KEY `uk_tarjeta_numero` (`numero_tarjeta`),
  ADD UNIQUE KEY `uk_vehiculo_tarjeta_activa` (`id_vehiculo`,`tarjeta_activa`),
  ADD KEY `idx_tarjeta_ueb_estado` (`id_ueb`,`estado`);

--
-- Indices de la tabla `tipo_movimiento`
--
ALTER TABLE `tipo_movimiento`
  ADD PRIMARY KEY (`id_tipo_movimiento`),
  ADD UNIQUE KEY `uk_tipo_movimiento_nombre` (`nombre`);

--
-- Indices de la tabla `ueb`
--
ALTER TABLE `ueb`
  ADD PRIMARY KEY (`id_ueb`),
  ADD UNIQUE KEY `uk_ueb_nombre` (`nombre_ueb`),
  ADD UNIQUE KEY `uk_ueb_reeup` (`codigo_reeup`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `uk_usuario_nombre` (`nombre_usuario`),
  ADD KEY `idx_usuario_rol` (`id_rol`),
  ADD KEY `idx_usuario_ueb` (`id_ueb`);

--
-- Indices de la tabla `vehiculo`
--
ALTER TABLE `vehiculo`
  ADD PRIMARY KEY (`id_vehiculo`),
  ADD UNIQUE KEY `uk_vehiculo_chapa` (`chapa`),
  ADD KEY `idx_vehiculo_ueb_activo` (`id_ueb`,`activo`);

--
-- Indices de la tabla `viaje`
--
ALTER TABLE `viaje`
  ADD PRIMARY KEY (`id_viaje`),
  ADD KEY `idx_viaje_fecha` (`fecha_salida`),
  ADD KEY `idx_viaje_vehiculo_fecha` (`id_vehiculo`,`fecha_salida`),
  ADD KEY `idx_viaje_ueb_fecha` (`id_ueb`,`fecha_salida`),
  ADD KEY `idx_viaje_chofer` (`id_chofer`),
  ADD KEY `idx_viaje_municipio` (`municipio_destino`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  MODIFY `id_log` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `chofer`
--
ALTER TABLE `chofer`
  MODIFY `id_chofer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `cierre_mensual`
--
ALTER TABLE `cierre_mensual`
  MODIFY `id_cierre` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimiento_combustible`
--
ALTER TABLE `movimiento_combustible`
  MODIFY `id_movimiento` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `precio_combustible`
--
ALTER TABLE `precio_combustible`
  MODIFY `id_precio` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tarjeta`
--
ALTER TABLE `tarjeta`
  MODIFY `id_tarjeta` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_vehiculo` int(11) NOT NULL AUTO_INCREMENT;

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
  ADD CONSTRAINT `fk_mov_tarjeta_destino` FOREIGN KEY (`id_tarjeta_destino`) REFERENCES `tarjeta` (`id_tarjeta`),
  ADD CONSTRAINT `fk_mov_tipo` FOREIGN KEY (`id_tipo_movimiento`) REFERENCES `tipo_movimiento` (`id_tipo_movimiento`),
  ADD CONSTRAINT `fk_mov_usuario_aprueba` FOREIGN KEY (`id_usuario_aprueba`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `fk_mov_usuario_registra` FOREIGN KEY (`id_usuario_registra`) REFERENCES `usuario` (`id_usuario`);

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
