-- EASEComb: conservar el tipo de combustible de cada movimiento.
-- Ejecutar UNA SOLA VEZ sobre una base de datos existente.
-- Backfill: se toma el combustible actual del vehículo asociado a la tarjeta origen
-- porque las versiones anteriores no guardaban un tipo de combustible en el movimiento.

ALTER TABLE movimiento_combustible
    ADD COLUMN tipo_combustible ENUM('Diesel','Gasolina') NULL
    AFTER id_tipo_movimiento;

UPDATE movimiento_combustible AS m
INNER JOIN tarjeta AS t ON t.id_tarjeta = m.id_tarjeta
INNER JOIN vehiculo AS v ON v.id_vehiculo = t.id_vehiculo
SET m.tipo_combustible = v.tipo_combustible
WHERE m.tipo_combustible IS NULL;

-- Ejecutar esta consulta y comprobar que el resultado sea 0.
SELECT COUNT(*) AS movimientos_sin_tipo_combustible
FROM movimiento_combustible
WHERE tipo_combustible IS NULL;

-- Si la consulta anterior devuelve 0, ejecutar esta restricción final.
ALTER TABLE movimiento_combustible
    MODIFY COLUMN tipo_combustible ENUM('Diesel','Gasolina') NOT NULL;
