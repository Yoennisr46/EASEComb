# Sistema informático para el control del consumo de combustibles en la EASE Guantánamo

![Estado](https://img.shields.io/badge/estado-en%20desarrollo-yellow)
![PHP](https://img.shields.io/badge/PHP-CodeIgniter%204-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0.16%2B-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)
![Licencia](https://img.shields.io/badge/licencia-{{LICENCIA}}-blue)

Repositorio oficial del Trabajo de Diploma:

> **Sistema informático para el control del consumo de combustibles en la EASE Guantánamo**

- **Autor:** Yoennis Rodriguez Cabrera
- **Tutora:** MSc. Mary Luz Matos Utria
- **Institución:** Universidad de Guantánamo — Facultad de Ciencias Técnicas
- **Carrera:** Ingeniería Informática
- **Año:** 2027
- **Estado:** En desarrollo / defensa prevista para febrero de 2027

---

## Descripción

Este repositorio contiene el código fuente, el diseño de la base de datos, la documentación y los artefactos asociados al Trabajo de Diploma **Sistema informático para el control del consumo de combustibles en la EASE Guantánamo**.

El proyecto aborda el control del consumo de combustible en la Empresa de Abastecimiento y Servicios a la Educación (EASE) de Guantánamo, que opera una flota de nueve medios de transporte inventariados en el modelo **BC-1** y dos tipos de combustible (**diésel** y **gasolina regular**). El proceso actual se realiza con documentos físicos y varios libros de Microsoft Excel, lo que provoca errores de fórmula, cifras inconsistentes entre modelos, precios escritos a mano en las fórmulas y pérdida de trazabilidad cuando una tarjeta cambia de unidad o es sustituida.

El sistema centraliza:

- Las **solicitudes** y **distribuciones** de combustible (flujo Economía/FINCIMEX → Dirección General).
- El **control de tarjetas** magnéticas y sus movimientos (cargas, consumos, transferencias, ajustes).
- Las **hojas de ruta** con verificación de distancias contra una tabla de referencia.
- El **cálculo del rendimiento** frente a la norma de consumo (km/L).
- El **cierre mensual** por UEB con instantánea por tarjeta.
- La generación de los datos de los **modelos estadísticos del SIEN** (0009-08, BC-1, BC-3, BC-4).

---

## Objetivo

Desarrollar un sistema informático que contribuya a elevar la eficiencia del control del consumo de combustible en la EASE Guantánamo.

### Idea a defender

Si se centraliza la información de las asignaciones, las tarjetas, los movimientos y las hojas de ruta en un sistema con reglas de validación, aprobación y auditoría, y se automatizan el cálculo del rendimiento y el cierre mensual, se reducirán los errores de cálculo y las inconsistencias entre modelos, se acortará el tiempo de confección de los reportes y mejorará la trazabilidad del combustible.

---

## Palabras clave

`sistema informático` · `control de combustible` · `EASE Guantánamo` · `SIEN` · `tarjetas magnéticas` · `gestión de flotas` · `XP`

---

## Metodología y tecnologías

### Metodología de desarrollo

**Programación Extrema (XP)**, con sus cinco etapas:

1. Exploración
2. Planificación
3. Diseño
4. Codificación
5. Pruebas

### Patrón de arquitectura

**Modelo-Vista-Controlador (MVC)**.

### Stack tecnológico

| Capa | Tecnología |
|---|---|
| Servidor web | Apache |
| Lenguaje / framework | PHP + CodeIgniter 4 |
| Interfaz | Bootstrap |
| Base de datos | MySQL 8.0.16+ |
| Control de versiones | Git + GitHub |

> MySQL 8.0.16+ es requisito obligatorio: el esquema usa `CHECK` reales, columnas generadas y `SIGNAL` en triggers y procedimientos.

---

## Estructura del repositorio

```text
.
├── docs/                       # Tesis, artículos, diagramas y anexos
│   ├── tesis/                  # Documento del Trabajo de Diploma
│   ├── diagramas/              # UML, MER, arquitectura
│   └── anexos/                 # Entrevistas, cuestionarios, hallazgos
├── src/                        # Código fuente CodeIgniter 4
│   ├── app/
│   │   ├── Controllers/
│   │   ├── Models/
│   │   ├── Views/
│   │   └── Config/
│   ├── public/                 # Punto de entrada (index.php, assets)
│   ├── writable/
│   └── tests/
├── database/
│   ├── easecomb_db_v2.sql      # Script de creación del esquema
│   └── seeds/                  # Datos iniciales
├── data/
│   └── enero_2026/             # Archivos reales usados para la validación
├── results/
│   ├── figuras/
│   └── tablas/
├── README.md
└── LICENSE
```

> Ajusta esta estructura según la organización real del repositorio.

---

## Modelo de datos

La base de datos `easecomb_db` (versión 2, refactorizada) implementa las reglas del negocio directamente en el gestor. Se organiza en los siguientes bloques:

### Catálogos y parámetros

- `ueb` — unidades empresariales de base (y la Dirección, que no es UEB pero tiene tarjetas).
- `rol` — roles del sistema.
- `parametro` — parámetros generales (empresa, código REEUP).
- `precio_combustible` — precios por tipo de combustible con **fecha de vigencia** (no fijos en el código).
- `tipo_movimiento` — tipos de movimiento con su efecto (`SUMA`/`RESTA`), si requiere aprobación y si permite tarjeta inactiva.
- `indicador_sien` — catálogo de indicadores del modelo 0009-08.

### Personas y flota

- `usuario` — usuarios del sistema con rol, UEB y baja lógica.
- `chofer` — choferes (no son usuarios del sistema).
- `vehiculo` — flota, con norma de consumo vigente (km/L), tipo de combustible y marca `incluye_en_bc`.
- `prueba_litro` — historial de normas (resultado anual de la "prueba del litro").

### Tarjetas y flujo de distribución

- `tarjeta` — tarjetas magnéticas; una sola **ACTIVA** por vehículo (índice único con columna generada).
- `solicitud_combustible` — solicitudes al nivel de Economía/Planificación.
- `distribucion_combustible` y `distribucion_detalle` — documento de distribución firmado por DT y DG.

### Operación y viajes

- `distancia_referencia` — tabla de distancias oficial entre origen y destino.
- `viaje` — hoja de ruta; copia la distancia oficial y calcula `desviacion_pct` como columna generada.
- `operacion_vehiculo_mes` — días trabajados por vehículo y mes (para "vehículo promedio trabajando").
- `plan_indicador` — plan mensual por indicador (columna "Plan" del 0009-08).

### Movimientos y cierre

- `movimiento_combustible` — movimientos de combustible con saldo en importe (CUP) y litros derivados del precio vigente. Transferencias como dos asientos enlazados por `grupo_transferencia`.
- `cierre_mensual` y `cierre_tarjeta` — cierre por UEB con instantánea por tarjeta.

### Auditoría

- `auditoria` — registro de acciones (INSERT, UPDATE, APROBAR, CERRAR, LOGIN, etc.) con JSON de detalles.

### Vistas de reporte

- `v_saldo_tarjeta` — saldo actual por tarjeta en importe y en litros.
- `v_rendimiento_mensual` — consumo mensual por vehículo, rendimiento real vs. norma y diferencia en litros.
- `v_sien_0009_08_mes` — indicadores mensuales del 0009-08 desde los datos operativos.
- `v_sien_flota_mes` — indicadores de flota promedio (existentes y trabajando).

### Reglas del negocio implementadas en la base de datos

- **Triggers** de validación y cálculo: saldo, período cerrado, aprobación obligatoria, actualización de la norma vigente desde `prueba_litro`, copia de la distancia oficial en `viaje`, auditoría de cambios en tarjeta y vehículo.
- **Procedimientos**: `sp_registrar_transferencia`, `sp_aprobar_movimiento`, `sp_cerrar_periodo`.
- **Funciones**: `fn_precio_vigente`, `fn_periodo_cerrado`.
- Los movimientos **no se eliminan** (trigger `trg_mov_bd`); se anulan cambiando su estado a `ANULADO`.

---

## Roles del sistema

| Rol | Responsabilidad |
|---|---|
| **Administrador del Sistema** | Usuarios, roles, copias de seguridad y auditoría |
| **Especialista** | Solicitudes, movimientos, hojas de ruta y reportes |
| **Director Técnico** | Supervisa consumos, valida normas y firma distribuciones |
| **Director General** | Aprueba cargas, transferencias y cierres |

---

## Requisitos

### Software

- PHP 8.1+ con extensiones `mysqli`, `pdo_mysql`, `mbstring`, `intl`, `json`
- CodeIgniter 4
- MySQL 8.0.16+
- Apache (o el servidor web de tu preferencia)
- Composer

### Entorno recomendado

```bash
composer install
cp env .env
# Edita .env con los datos de conexión a MySQL:
#   database.default.hostname = localhost
#   database.default.database = easecomb_db
#   database.default.username = {{USUARIO}}
#   database.default.password = {{CONTRASENA}}
```

---

## Instalación

```bash
git clone {{URL_DEL_REPOSITORIO}}
cd {{NOMBRE_DEL_REPOSITORIO}}
```

### 1. Crear la base de datos

```bash
mysql -u {{USUARIO}} -p < database/easecomb_db_v2.sql
```

### 2. Configurar el entorno

```bash
cd src
composer install
cp env .env
```

### 3. Levantar la aplicación

```bash
# Con el servidor embebido de PHP (desarrollo)
php spark serve

# O con Apache, apuntando el DocumentRoot a src/public
```

La aplicación queda disponible en `http://localhost:8080` (o la URL configurada).

---

## Uso

### Flujo principal del sistema

1. **Solicitud de combustible** — el Especialista registra una solicitud con litros y tipo de combustible.
2. **Confirmación de Economía** — se confirma y se registra el importe autorizado a cargar en FINCIMEX.
3. **Distribución** — se elabora el documento de distribución con el detalle por tarjeta; lo firman el Director Técnico y el Director General.
4. **Carga FINCIMEX** — se registra la carga efectiva; el sistema genera un movimiento `ENTRADA_CARGA` en estado `PENDIENTE`.
5. **Aprobación** — el Director General aprueba el movimiento; el trigger actualiza el saldo de la tarjeta.
6. **Operación** — el Especialista registra hojas de ruta (`viaje`) y consumos (`CONSUMO`) con chit del servicentro.
7. **Conciliación** — conciliación semanal de consumos con los chits.
8. **Cierre mensual** — el procedimiento `sp_cerrar_periodo` valida que no haya movimientos pendientes y guarda la instantánea por tarjeta.

### Cálculo del rendimiento

- El **consumo esperado** de un viaje = distancia recorrida ÷ norma de consumo (km/L).
- El **rendimiento real** = km totales ÷ litros consumidos.
- La **diferencia en litros** = litros reales − litros según norma.
- La vista `v_rendimiento_mensual` devuelve estos valores por vehículo y mes.

### Cierre mensual

```sql
CALL sp_cerrar_periodo({{id_ueb}}, '2026-01-01', {{id_usuario}});
```

El procedimiento:

- Rechaza el cierre si el período ya existe o si hay movimientos `PENDIENTE`.
- Inserta una fila por tarjeta en `cierre_tarjeta` con saldo inicial, entradas, transferencias, consumo y saldo final.
- Registra la acción en `auditoria`.

### Transferencias entre tarjetas

```sql
CALL sp_registrar_transferencia(
  {{id_tarjeta_origen}},
  {{id_tarjeta_destino}},
  {{importe}},
  NOW(),
  {{id_usuario}},
  '{{observaciones}}'
);
```

- Genera dos asientos enlazados (`TRANSFERENCIA_SALIDA` y `TRANSFERENCIA_ENTRADA`) con el mismo `grupo_transferencia`.
- Valida que ambas tarjetas sean del mismo tipo de combustible.
- La aprobación (`sp_aprobar_movimiento`) solo puede realizarla el Director General y aprueba el grupo completo.

---

## Datos de validación

La propuesta se contrasta con los **archivos reales del cierre de enero de 2026** de la EASE Guantánamo. Los datos se encuentran en `data/enero_2026/`.

Hallazgos documentados en el Anexo 4 del Trabajo de Diploma:

- Errores de fórmula en los libros de Excel.
- Cifras que no coinciden entre modelos estadísticos.
- Precios escritos a mano dentro de las fórmulas.
- Imposibilidad de seguir el historial de una tarjeta cuando cambia de unidad o es sustituida.

---

## Reproducibilidad

Para reproducir el contraste con enero de 2026:

```bash
# 1. Crear la base de datos
mysql -u {{USUARIO}} -p < database/easecomb_db_v2.sql

# 2. Cargar los datos de enero de 2026
mysql -u {{USUARIO}} -p easecomb_db < data/enero_2026/carga_inicial.sql

# 3. Ejecutar el cierre mensual de cada UEB
CALL sp_cerrar_periodo(1, '2026-01-01', 1);
CALL sp_cerrar_periodo(2, '2026-01-01', 1);
CALL sp_cerrar_periodo(3, '2026-01-01', 1);
CALL sp_cerrar_periodo(4, '2026-01-01', 1);

# 4. Consultar los resultados
SELECT * FROM v_rendimiento_mensual WHERE periodo = '2026-01-01';
SELECT * FROM v_sien_0009_08_mes   WHERE periodo = '2026-01-01';
```

Notas de reproducibilidad:

- Versión del esquema: `easecomb_db_v2.sql`
- Semilla aleatoria: no aplica (datos reales)
- Hardware utilizado: {{CPU/GPU/RAM}}
- Tiempo aproximado de ejecución: {{TIEMPO}}

---

## Validación

- **Contraste con los datos de enero de 2026** — comparación del cierre generado por el sistema con el cierre real en Excel.
- **Medición del tiempo de confección** — tiempo de elaboración del cierre mensual antes y después.
- **Criterio de los usuarios** — encuesta de validación (Anexo 3), con resultados en el Anexo 8.

---

## Factibilidad económica

Se evaluó con los indicadores:

- **VAN** — Valor Actual Neto
- **TIR** — Tasa Interna de Retorno
- **PRI** — Plazo de Recuperación de la Inversión

Tasa de descuento aplicada: **15 %**. Los supuestos y el flujo de caja están en el Anexo correspondiente del Trabajo de Diploma.

---

## Cómo citar

Si utilizas este proyecto o sus resultados, cita el Trabajo de Diploma:

```bibtex
@thesis{rodriguez2027easecomb,
  author = {Rodriguez Cabrera, Yoennis},
  title  = {Sistema informático para el control del consumo de combustibles en la EASE Guantánamo},
  school = {Universidad de Guantánamo, Facultad de Ciencias Técnicas},
  year   = {2027},
  type   = {Trabajo de Diploma en opción al título de Ingeniero Informático},
  note   = {Tutora: MSc. Mary Luz Matos Utria}
}
```

También puedes citar el repositorio:

```bibtex
@misc{rodriguez2027easecomb_repo,
  author       = {Rodriguez Cabrera, Yoennis},
  title        = {Sistema informático para el control del consumo de combustibles en la EASE Guantánamo},
  year         = {2027},
  publisher    = {GitHub},
  howpublished = {\url{{{URL_DEL_REPOSITORIO}}}}
}
```

---

## Licencia

Este proyecto se distribuye bajo la licencia **{{LICENCIA}}**. Consulta el archivo `LICENSE` para más detalles.

> Nota: si los datos de la EASE Guantánamo tienen condiciones de uso distintas, indícalo aquí.

---

## Agradecimientos

A la tutora, MSc. Mary Luz Matos Utria, por su guía durante todo el proceso. A la Universidad de Guantánamo y al claustro de la Facultad de Ciencias Técnicas. A la EASE Guantánamo, en especial al Director Técnico de Energía y Transporte, Berlin Rodríguez Cabrera, y a la Especialista María del C. Faure Bubaire, por facilitar los datos y archivos necesarios. A la familia, por su apoyo incondicional.

---

## Contacto

- **Autor:** Yoennis Rodriguez Cabrera
- **Correo:** {{CORREO}}
- **GitHub:** [@{{USUARIO}}](https://github.com/{{USUARIO}})
- **Institución:** Universidad de Guantánamo

---

## Estado del proyecto

- [x] Propuesta
- [x] Marco teórico
- [x] Caracterización del objeto de estudio
- [x] Diseño de la base de datos
- [ ] Codificación de la interfaz web
- [ ] Pruebas de aceptación con la especialista
- [ ] Contraste con el cierre de enero de 2026
- [ ] Redacción final de la tesis
- [ ] Defensa
