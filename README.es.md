# Sistema ZEUS

[English](README.md) · **Español**

Sistema de gestión para taller mecánico y venta de repuestos: clientes,
vehículos, compras a proveedores, órdenes de trabajo, facturación y caja.

Trabajo de tesis de **Miguel Ángel Villalba Cabañas** para optar al título de
**Licenciatura en Análisis de Sistemas Informáticos**, presentado en
noviembre de 2019.

La versión original de la tesis fue desarrollada en PHP nativo (procedural,
sin framework). Este año el proyecto fue actualizado y reescrito por completo
en arquitectura MVC con Laravel, manteniendo la base de datos y la lógica de
negocio original. El código PHP nativo de 2019 se conserva en
[`legacy/`](legacy/) como referencia histórica.

## Stack

| Capa | Tecnología |
|---|---|
| Backend | Laravel 13 sobre **PHP 8.4.27** (versión fija) |
| Base de datos | PostgreSQL 16 |
| Infraestructura | Docker Compose: PHP-FPM, Nginx, PostgreSQL, worker de colas |
| Frontend | AdminLTE (Bootstrap 3), heredado y adaptado del sistema original |

## Requisitos

- Docker y Docker Compose v2

No hace falta tener PHP, Composer ni PostgreSQL instalados en la máquina. Todo
el stack, incluida la base de datos, corre en contenedores.

## Puesta en marcha

```sh
cp .env.example .env        # opcional: se crea solo en el primer arranque
docker compose up -d --build
```

La aplicación queda disponible en **http://localhost:8100**.

En el primer arranque, el contenedor `app` hace lo siguiente de forma automática:

1. corre `composer install` si falta `vendor/` (el código se monta como
   volumen, así que el `vendor/` de la imagen queda oculto),
2. crea `.env` a partir de `.env.example` si no existe,
3. genera `APP_KEY` si está vacía,
4. aplica las migraciones pendientes (`php artisan migrate --force`).

El primer arranque puede tardar unos minutos mientras se instalan las
dependencias. Nginx y el worker de colas esperan a que PHP-FPM esté sano
(healthy).

### Puertos en el host

| Servicio | Por defecto | Variable en `.env` |
|---|---|---|
| Aplicación web | `8100` | `APP_PORT` |
| PostgreSQL | `5433` | `DB_FORWARD_PORT` |

### Comandos útiles

```sh
docker compose ps                         # estado y salud de cada servicio
docker compose logs -f app                # logs de la aplicación / PHP-FPM
docker compose exec app php artisan test  # correr los tests
docker compose exec app php artisan tinker
docker compose down                       # detener (conserva el volumen de la BD)
docker compose down -v                    # detener Y borrar el volumen de la BD
```

## Acceso de prueba

| Usuario | Contraseña | Grupo |
|---|---|---|
| `MAVC` | `123` | ROOT (acceso total) |
| `LION` | `123` | Gerente General |

## Base de datos

Por defecto, `docker compose up` levanta un contenedor `db` con PostgreSQL 16
(`postgres:16.14-alpine`). Si el volumen `db_data` está **vacío**, carga
`docker/postgres/init.sql`, un dump completo del esquema y los datos ya
corregidos. Si el volumen ya existe, Postgres ignora el dump y conserva los
datos actuales. Para restaurar desde cero, corré `docker compose down -v` y
después `docker compose up -d`.

Los cambios de esquema posteriores al dump están en `database/migrations/` y
se aplican solos al iniciar el contenedor `app`. Por ejemplo,
`add_audit_timestamps_to_document_tables` agrega `created_at`/`updated_at` a
las 19 tablas de documentos transaccionales. Las migraciones son idempotentes,
así que se pueden correr sin problema sobre una BD que ya tiene las columnas.

### Usar un PostgreSQL externo

Editá `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en
`.env`. Para cargar los datos iniciales en ese servidor:

```sh
docker run --rm -i -e PGPASSWORD=<contraseña> postgres:16-alpine \
  psql -h <host> -U <usuario> -c "CREATE DATABASE golden_zeus"
docker run --rm -i -e PGPASSWORD=<contraseña> postgres:16-alpine \
  psql -h <host> -U <usuario> -d golden_zeus < docker/postgres/init.sql
docker compose up -d   # aplica encima las migraciones pendientes
```

### Origen del esquema

El esquema original se restauró desde `legacy/golden_zeus.backup` (el backup
del sistema legacy) y se corrigió antes de generar el dump:

- se agregaron secuencias de auto-incremento en unas 60 claves primarias que
  no las tenían (el sistema legacy generaba los IDs a mano),
- se agregaron índices faltantes en columnas de clave foránea,
- se corrigió el tipo de `motivo_garantia.id_motgar`, que estaba tipado
  `date` en vez de entero,
- se normalizó `paginas.pag_direc` (el slug de ruta de cada módulo),
  reemplazando los nombres de archivo PHP originales por slugs limpios.

## Estructura del sistema

El acceso a cada módulo se controla por grupo de usuario mediante una matriz
de permisos (lectura / inserción / edición / borrado), administrable desde
**Administrar Accesos → Permisos**. Los módulos están organizados en:

- **Mantenimiento y Seguridad**: clientes, vehículos, funcionarios, proveedores, catálogos
- **Gestión de Compras**: pedidos, órdenes de compra, facturas de compra, notas de crédito/débito, ajustes de stock
- **Gestión de Servicios**: recepción de vehículos, diagnóstico, presupuesto, orden de trabajo, control de calidad
- **Gestión de Facturación**: apertura/cierre de caja, facturación, cobros, arqueo
- **Gestión de Informes**: reportes de compras, servicios, facturación y datos referenciales
- **Configuraciones**: módulos, páginas, manual de usuario
- **Administrar Accesos**: usuarios y permisos

## Autenticación y permisos

- El modelo autenticable es `App\Models\Usuario` (tabla `usuario`), no el
  `User` por defecto de Laravel. El login es por `usu_nick`, no por email.
- Las contraseñas legacy están en MD5. `LoginController` valida contra MD5 y
  re-hashea la contraseña a bcrypt de forma transparente en el primer login
  exitoso.
- Los permisos replican la tabla `permisos` original: cuatro booleanos
  (leer/insertar/editar/borrar) por (grupo, página).
  `Usuario::puedeAcceder($slug, $accion)` los verifica. El middleware
  `permiso` (`EnsurePermiso`) infiere `$accion` según el método del
  controlador (index/show → leer, create/store → insertar, edit/update →
  editar, destroy → borrar).
- `Route::permittedResource($slug, Controller::class)` (una macro en
  `AppServiceProvider`) equivale a `Route::resource()` más los middleware
  `auth` y `permiso:$slug`.
- El menú lateral (`layouts/app.blade.php`) lo arma `Usuario::menu()`, que lee
  `modulos`, `paginas` y `permisos` según el grupo del usuario logueado.

## Convenciones de código

- Cada tabla ya tiene su modelo Eloquent en `app/Models/`, generado con
  `php artisan zeus:generate-models` a partir de `information_schema` y
  `pg_constraint` en vivo. Las claves primarias tienen nombres no estándar
  (`id_cliente`, no `id`). Por defecto los modelos tienen
  `$timestamps = false`, salvo los documentos transaccionales con auditoría.
  Volver a correr el generador omite los archivos existentes, salvo que se
  pase `--force`.
- Los módulos simples de una sola tabla (ej. `ciudad`, `cargo`) usan un único
  `index.blade.php` con modales Bootstrap 3 para crear/editar/borrar.
- Los módulos con formularios más largos o selects de clave foránea (ej.
  `funcionario`, `vehiculo`, `usuario`) usan páginas `create`/`edit`
  separadas.
- Los documentos transaccionales de cabecera + detalle (`pedido`, `factura`,
  `ajuste`, etc.):
  - usan rutas de recurso completas y un editor de líneas en JavaScript plano
    (agregar/quitar fila),
  - envuelven la escritura de cabecera + detalle en `DB::transaction()`,
  - recalculan siempre los totales en el servidor, sin confiar nunca en lo
    que envía el cliente,
  - se cancelan con una "anulación" (`id_estado` → ANULADO) en vez de un
    borrado físico, cuando la tabla tiene esa columna y/o la referencian otros
    documentos.
- Las rutas de los módulos están en `routes/modulos/*.php` y se incluyen
  solas desde `routes/modulos.php`.
- El diseño está en `public/assets/css/zeus-theme.css` (todas las pantallas)
  y `public/assets/css/login.css` (login). El tema se carga después de
  AdminLTE y re-estiliza su markup estándar (`box`, `table`, `btn`, `modal`,
  `label`…), así que las vistas nuevas solo necesitan las clases habituales
  de AdminLTE/Bootstrap 3. Evitá los colores inline: rompen la consistencia.

## Facturación electrónica (SIFEN)

El sistema está preparado para la SIFEN (facturación electrónica de la SET).
La factura **siempre** se genera y es válida en ZEUS; su versión electrónica
se registra en la tabla `factura_electronica` y se envía en segundo plano
(worker de colas), así una caída de la SIFEN nunca bloquea una venta.

- **Hoy no hay integración** (`SIFEN_DRIVER=pendiente`): cada factura muestra
  **"Pendiente de integración con la SIFEN"** en el listado, en su detalle y
  en el mensaje al generarla.
- **Para integrar:** crear una clase que implemente
  `App\Services\Sifen\Contracts\ClienteSifen` (web services de la SET o una
  API de terceros), registrarla en `drivers` de `config/sifen.php`, completar
  las variables `SIFEN_*` del `.env` (RUC, certificado, CSC, ...), poner su
  clave en `SIFEN_DRIVER` y correr
  `docker compose exec app php artisan sifen:enviar-pendientes` para enviar
  las facturas acumuladas.
- `App\Services\Sifen\ConstructorDocumento` arma los grupos del documento
  electrónico (`gTimb`, `gEmis`, `gDatRec`, `gCamItem`, ...) a partir de la
  factura y lista en `faltantes` los datos que todavía faltan.
- Estados: pendiente de integración, pendiente de envío, en proceso,
  aprobada, aprobada con observaciones, rechazada, cancelada y error (se
  reintenta solo). Anular una factura aprobada envía el evento de
  cancelación a la SIFEN.

## Seguridad

- **Valores por defecto seguros para producción:** `APP_ENV=production`,
  `APP_DEBUG=false` (activá `APP_DEBUG=true` solo en tu máquina: muestra
  trazas, SQL y rutas internas a cualquiera que provoque un error).
- **La base de datos solo se publica en `127.0.0.1`.** Nunca expongas el
  puerto 5433 a la red y cambiá `DB_PASSWORD` antes de un despliegue real.
- **Cambiá las contraseñas de prueba** (`MAVC`/`LION` → `123`) antes de usar
  el sistema en serio. Las contraseñas nuevas requieren al menos 8
  caracteres, con letras y números.
- **Fuerza bruta en el login:** 5 intentos por minuto por usuario + IP, y 20
  cada 15 minutos por usuario desde cualquier IP. Un usuario inexistente
  tarda lo mismo en rechazarse que una contraseña incorrecta, así no se
  pueden adivinar usuarios válidos.
- **XSS:** nunca pongas salida de Blade dentro de manejadores inline
  (`onclick="...{{ $x }}"`); usá atributos `data-*` y leelos desde JS. El
  JavaScript que arma HTML debe pasar el texto de la base por `zeusEsc()`.
  Los botones de borrar/anular usan `<form data-confirm="...">`.
- **Filtros de búsqueda:** pasan por `filtroTexto()`, `filtroEntero()` y
  `filtroFecha()` (en el `Controller` base), que descartan valores mal
  formados antes de que lleguen a PostgreSQL.
- **Permisos:** una acción de controlador que no sea CRUD y modifique datos
  debe declarar su acción (`permiso:slug,editar`); si no, se rechaza.
- `App\Http\Middleware\SecurityHeaders` envía Content-Security-Policy,
  `X-Frame-Options`, `Permissions-Policy` y `no-store` en páginas con sesión.
- Detrás de HTTPS, configurá `SESSION_SECURE_COOKIE=true`.
- `tests/Feature/SecurityTest.php` protege estas reglas.

## Infraestructura Docker

| Archivo | Función |
|---|---|
| `docker/php/Dockerfile` | Imagen PHP-FPM sobre `php:8.4.27-fpm-alpine`. Las dependencias de compilación se eliminan después de compilar las extensiones. Healthcheck de FPM. |
| `docker/php/conf.d/zeus.ini` | OPcache, zona horaria `America/Asuncion`, límites de subida, `expose_php=Off` |
| `docker/php/php-fpm.d/zz-zeus.conf` | Pool de procesos y endpoint `/ping` para el healthcheck |
| `docker/php/entrypoint.sh` | Preparación del primer arranque (vendor, `.env`, `APP_KEY`, migraciones) |
| `docker/nginx/default.conf` | Cabeceras de seguridad, gzip, caché de assets estáticos. Solo se ejecuta `public/index.php`. |
| `.dockerignore` | Deja `.git`, `vendor/`, `legacy/` y `.env` fuera de la imagen |

### Rendimiento en Docker Desktop (Windows/macOS)

Los archivos montados desde el equipo anfitrión son unas 700 veces más
lentos de acceder desde el contenedor que su propio disco (medido: 25 s
contra 34 ms para recorrer `vendor/`). Por eso `vendor/` y
`storage/framework` viven en volúmenes de Docker (`vendor`, `framework`) en
vez del montaje, y el contenedor `app` precompila rutas, eventos y vistas al
arrancar. Las páginas responden en ~50–150 ms.

Mientras desarrollás:

- Después de editar archivos en `routes/`, corré
  `docker compose exec app php artisan route:cache` (o reiniciá `app`).
- `composer require` se corre dentro del contenedor
  (`docker compose exec app composer require ...`); las dependencias se
  reinstalan solas al arrancar cuando cambia `composer.lock`.
- El `vendor/` de tu editor en el host puede estar desactualizado; no se usa
  al ejecutar.

Para actualizar PHP, cambiá `PHP_VERSION` en `docker-compose.yml` y en
`docker/php/Dockerfile` junto con `config.platform.php` en `composer.json`, y
después corré `docker compose up -d --build`.

## Autor

Miguel Villalba
📧 mike.mavc27@gmail.com

## Licencia

Este proyecto está bajo la licencia MIT. Ver [LICENSE](LICENSE).
