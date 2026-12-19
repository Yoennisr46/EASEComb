# EASEComb — Control del consumo de combustibles

Aplicación web para administrar la flota, choferes, tarjetas magnéticas, movimientos de combustible, viajes, cierres mensuales y reportes de la EASE Guantánamo.

## Tecnologías y requisitos

- PHP 8.1 o superior.
- CodeIgniter 4 y Composer.
- MySQL 8.0+ o MariaDB 10.4+.
- Apache con `mod_rewrite` habilitado y `AllowOverride All` para la carpeta pública.
- Extensiones PHP: `mysqli`, `mbstring`, `intl`, `json`, `fileinfo`.

## Estructura real del repositorio

```text
app/                 Código MVC y configuración CodeIgniter
public/              Punto de entrada y recursos públicos
  .htaccess          Reescritura de URLs para Apache
system/              Framework CodeIgniter
writable/            Caché, sesiones, logs y archivos temporales
tests/               Pruebas
easecomb_db.sql      Esquema y datos iniciales de la base de datos
env                  Plantilla de configuración local
composer.json        Dependencias PHP
```

## Instalación en servidor local

1. Coloca/clona el proyecto dentro de la carpeta de sitios de Apache. Por ejemplo: `C:\\xampp\\htdocs\\easecomb`.
2. Crea la base de datos:

   ```sql
   CREATE DATABASE easecomb_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```

3. Importa el script incluido en la raíz:

   ```bash
   mysql -u root -p easecomb_db < easecomb_db.sql
   ```

   También puedes importarlo desde phpMyAdmin seleccionando primero la base de datos `easecomb_db`.

4. Instala las dependencias desde la raíz del proyecto:

   ```bash
   composer install
   ```

5. Copia `env` como `.env` y revisa estos parámetros:

   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost/easecomb/public/'
   database.default.hostname = localhost
   database.default.database = easecomb_db
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

   Cambia `app.baseURL` si la carpeta o el puerto de tu servidor son distintos. Si configuras un VirtualHost cuyo DocumentRoot apunta directamente a `public/`, utiliza la URL raíz del VirtualHost, por ejemplo `http://easecomb.local/`.

6. En Apache, habilita `mod_rewrite` y permite el uso de `.htaccess`. Lo recomendado es configurar el DocumentRoot del sitio en la carpeta `public/`. El archivo `public/.htaccess` del proyecto redirige las rutas de la aplicación a `public/index.php`.

7. Abre la URL configurada en `app.baseURL`. Para desarrollo también puedes ejecutar desde la raíz:

   ```bash
   php spark serve
   ```

   Con el servidor integrado, ajusta `app.baseURL` a `http://localhost:8080/`.

## Módulos y operaciones

- Dashboard con indicadores, alertas, movimientos y viajes recientes.
- CRUD de vehículos, choferes, UEB, tarjetas, viajes, precios, usuarios y roles.
- Registro de movimientos con estado pendiente, aprobación/rechazo y actualización de saldos al aprobar.
- Cierres mensuales y consultas de consumo, SIEN, BC-3/BC-4 y rendimiento por vehículo.
- Auditoría de acciones y operaciones de usuario.
- Perfil de usuario con cambio de nombre de acceso y contraseña.

Las eliminaciones son físicas cuando no existen referencias que deban conservarse. Se bloquea la eliminación de registros con dependencias históricas. Los movimientos aprobados no se eliminan porque ya modificaron los saldos; auditoría y cierres se mantienen como registros históricos.

## Validaciones principales

- Carnet de identidad del chofer: 11 dígitos y único.
- Chapa de vehículo: alfanumérica y única.
- Capacidades, litros, precios y normas: valores numéricos no negativos o positivos según la operación.
- Fechas de viaje y vigencias: formato válido y coherencia cronológica.
- Tarjeta activa: un vehículo no puede tener más de una tarjeta activa.
- UEB, vehículo, chofer, tarjeta y rol: las referencias deben existir y ser compatibles.
- Contraseñas nuevas: mínimo 8 caracteres; se almacenan mediante hash seguro.

## Pruebas antes de usar datos reales

1. Importa la base de datos en una instancia de pruebas.
2. Configura `.env` con las credenciales locales.
3. Inicia sesión con un usuario que exista en la tabla `usuario`; no se presupone una contraseña por defecto.
4. Prueba crear, editar y eliminar registros sin dependencias.
5. Comprueba que el sistema impida eliminar vehículos, tarjetas, usuarios o UEB referenciados.
6. Registra un movimiento pendiente, apruébalo con un usuario autorizado y verifica los saldos.
7. Prueba un cierre mensual en un periodo de ensayo y compara los reportes con los datos de origen.

**Importante:** la validación realizada sobre el repositorio es estática. La ejecución integral debe comprobarse en tu servidor con la versión concreta de PHP, Apache y MySQL/MariaDB, especialmente por las restricciones y relaciones definidas en el script SQL. Haz una copia de seguridad antes de aplicar cambios sobre una base de datos con información real.

## Documentación

El repositorio incluye el documento de tesis y el script SQL que deben consultarse junto con el código al ampliar reglas de negocio o modificar el esquema.
