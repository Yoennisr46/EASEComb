-- EASEComb: autorización de viajes/movimientos y desvinculación controlada de tarjetas.
-- Aplicar una sola vez sobre la base easecomb_db ya existente.

-- 1) Un viaje debe tener aprobación registrada.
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

-- Los viajes que ya existían se conservan como históricos autorizados.
UPDATE viaje
SET estado_autorizacion = 'APROBADO'
WHERE estado_autorizacion = 'PENDIENTE';

-- 2) Permite desvincular una tarjeta sin borrar su historial ni su saldo.
ALTER TABLE tarjeta
    MODIFY COLUMN id_vehiculo INT(11) NULL;

-- 3) El movimiento conserva el vehículo al que estaba asociada la tarjeta
-- cuando se registró, aunque esta se desvincule después.
ALTER TABLE movimiento_combustible
    ADD COLUMN id_vehiculo INT(11) NULL AFTER id_tarjeta,
    ADD KEY fk_mov_vehiculo (id_vehiculo),
    ADD CONSTRAINT fk_mov_vehiculo FOREIGN KEY (id_vehiculo) REFERENCES vehiculo(id_vehiculo);

UPDATE movimiento_combustible m
INNER JOIN tarjeta t ON t.id_tarjeta = m.id_tarjeta
SET m.id_vehiculo = t.id_vehiculo
WHERE m.id_vehiculo IS NULL;

-- 4) Solicitudes: las presenta el Director Técnico (nivel 80)
-- y solo las aprueba/rechaza el Director (nivel 90).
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
