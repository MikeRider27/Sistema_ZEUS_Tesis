# Sistema ZEUS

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

- **Backend:** Laravel 13 (PHP 8.4)
- **Base de datos:** PostgreSQL
- **Infraestructura:** Docker Compose (PHP-FPM + Nginx + PostgreSQL + worker de colas)
- **Frontend:** AdminLTE (Bootstrap 3), heredado y adaptado del sistema original

## Requisitos

- Docker y Docker Compose

No hace falta PHP, Composer ni PostgreSQL instalados en la máquina: todo el
stack, incluida la base de datos, corre en contenedores.

## Puesta en marcha

```sh
cp .env.example .env
docker compose up -d --build
```

La aplicación queda disponible en **http://localhost:8100**.

Por defecto, `docker compose up` levanta también un contenedor `db` con
PostgreSQL 16, precargado con el esquema y los datos ya corregidos
(`docker/postgres/init.sql`) — no requiere correr migraciones aparte. Si en
cambio querés apuntar a un PostgreSQL propio (local o remoto), editá
`DB_HOST`/`DB_PORT`/`DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD` en `.env` antes
de levantar los contenedores.

## Acceso de prueba

| Usuario | Contraseña | Grupo |
|---|---|---|
| `MAVC` | `123` | ROOT (acceso total) |
| `LION` | `123` | Gerente General |

## Estructura del sistema

El acceso a cada módulo se controla por grupo de usuario mediante una matriz
de permisos (lectura / inserción / edición / borrado), administrable desde
**Administrar Accesos → Permisos**. Los módulos están organizados en:

- **Mantenimiento y Seguridad** — clientes, vehículos, funcionarios, proveedores, catálogos
- **Gestión de Compras** — pedidos, órdenes de compra, facturas de compra, notas de crédito/débito, ajustes de stock
- **Gestión de Servicios** — recepción de vehículos, diagnóstico, presupuesto, orden de trabajo, control de calidad
- **Gestión de Facturación** — apertura/cierre de caja, facturación, cobros, arqueo
- **Gestión de Informes** — reportes de compras, servicios, facturación y datos referenciales
- **Configuraciones** — módulos, páginas, manual de usuario
- **Administrar Accesos** — usuarios y permisos

## Base de datos

PostgreSQL 16. `docker/postgres/init.sql` es un dump completo de la base ya
corregida y es lo que carga el contenedor `db` la primera vez que se levanta
(sobre un volumen vacío; si el volumen `db_data` ya existe, Postgres lo ignora
y conserva los datos actuales).

El esquema original se restauró desde `golden_zeus.backup` (el backup del
sistema legacy) y se corrigió antes de generar ese dump: se agregaron
secuencias de auto-incremento en ~60 claves primarias que no las tenían (el
sistema legacy generaba los IDs manualmente), índices faltantes en columnas
de clave foránea, se corrigió el tipo de `motivo_garantia.id_motgar` (estaba
tipado `date` en vez de entero), y se normalizó `paginas.pag_direc` (usada
como slug de ruta de cada módulo) reemplazando los nombres de archivo PHP
originales por slugs limpios.

## Autenticación y permisos

- `App\Models\Usuario` (tabla `usuario`) es el modelo autenticable, no el
  `User` por defecto de Laravel. El login es por `usu_nick`, no por email.
- Las contraseñas legacy están en MD5; `LoginController` valida contra MD5 y
  la re-hashea a bcrypt de forma transparente en el primer login exitoso.
- Los permisos replican la tabla `permisos` original: por (grupo, página),
  cuatro booleanos (leer/insertar/editar/borrar). `Usuario::puedeAcceder($slug,
  $accion)` los verifica; el middleware `permiso` (`EnsurePermiso`) infiere
  `$accion` automáticamente según el método del controlador (index/show→leer,
  create/store→insertar, edit/update→editar, destroy→borrar).
- `Route::permittedResource($slug, Controller::class)` (macro en
  `AppServiceProvider`) equivale a `Route::resource()` + middleware `auth` +
  `permiso:$slug`.
- El menú lateral (`layouts/app.blade.php`) se arma desde `Usuario::menu()`,
  que lee `modulos`/`paginas`/`permisos` según el grupo del usuario logueado.

## Convenciones de código

- El modelo Eloquent de cada tabla ya existe en `app/Models/` (generado con
  `php artisan zeus:generate-models` a partir de `information_schema`/
  `pg_constraint` en vivo). Las claves primarias tienen nombres no estándar
  (`id_cliente`, no `id`), y `$timestamps = false` en todos los modelos.
  Volver a correr el generador omite los archivos existentes salvo que se
  pase `--force`.
- Los módulos simples de una sola tabla (ej. `ciudad`, `cargo`) usan un único
  `index.blade.php` con modales Bootstrap 3 para crear/editar/borrar, sin
  páginas separadas.
- Los módulos con formularios más largos o selects de clave foránea (ej.
  `funcionario`, `vehiculo`, `usuario`) usan páginas `create`/`edit` separadas.
- Los documentos transaccionales de cabecera+detalle (`pedido`, `factura`,
  `ajuste`, etc.) usan rutas de recurso completas, un editor de líneas en
  JavaScript plano (agregar/quitar fila), y envuelven la escritura de
  cabecera+detalle en `DB::transaction()`. Los totales siempre se recalculan
  en el servidor, nunca se confía en lo enviado por el cliente. La
  cancelación es una "anulación" (`id_estado` → ANULADO) en vez de borrado
  físico donde la tabla tiene esa columna y/o es referenciada por otros
  documentos.
- Las rutas de los módulos están en `routes/modulos/*.php` (incluidas
  automáticamente por `routes/modulos.php`), no todas en un solo archivo.

## Autor

Miguel Villalba
📧 mike.mavc27@gmail.com

## Licencia

Este proyecto está bajo la licencia MIT. Ver el archivo [LICENSE](LICENSE) para más detalles.
