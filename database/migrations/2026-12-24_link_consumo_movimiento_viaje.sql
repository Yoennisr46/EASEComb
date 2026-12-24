-- EASEComb: vincular el consumo automático con el viaje que lo originó.
-- Ejecutar UNA SOLA VEZ sobre una base de datos existente.
-- La restricción UNIQUE evita registrar más de un consumo automático por viaje.

ALTER TABLE movimiento_combustible
    ADD COLUMN id_viaje INT(11) NULL AFTER id_tarjeta_destino,
    ADD UNIQUE KEY uk_mov_viaje (id_viaje),
    ADD CONSTRAINT fk_mov_viaje
        FOREIGN KEY (id_viaje) REFERENCES viaje (id_viaje);
