# MyPOS · API de punto de venta (ISC305)

API REST en Laravel 13 con MySQL, protegida con Sanctum, para un punto de venta: categorías, productos, clientes y ventas con su detalle. Todas las entidades tienen auditoría y borrado suave. **No hay pantallas web**: la API se usa desde Postman.

## Requisitos

- PHP 8.3 o superior con la extensión `pdo_mysql`, Composer 2 y MySQL (XAMPP o Laragon sirven).
- Postman.

## Instalación (Windows)

1. Encienda MySQL y cree la base de datos `mypos`:

   ```sql
   CREATE DATABASE mypos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Desde la carpeta `Mypsot`, instale las dependencias:

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Revise en `.env` los valores `DB_USERNAME` y `DB_PASSWORD` de su MySQL. Por defecto son `root` sin contraseña.

4. Cree las tablas y su usuario, y levante el servidor:

   ```powershell
   php artisan migrate
   php artisan pos:usuario        # pide nombre, correo y contraseña; no hay usuarios predeterminados
   php artisan serve
   ```

### Datos de prueba (opcional, solo en desarrollo)

Ponga en `SEED_USER_EMAIL`, dentro de `.env`, el correo de un usuario existente y ejecute:

```powershell
php artisan db:seed
```

Esto crea 5 categorías, 30 productos y 15 clientes a nombre de ese usuario (`created_by`). El seeder no se ejecuta en producción.

## Base ISC305

| Elemento | Implementación |
| --- | --- |
| ModelBase | `app/Models/ModelBase.php`: SoftDeletes y llenado automático de `created_by`, `updated_by` y `deleted_by` con el usuario del token. Todas las entidades la heredan; `User` sigue siendo `Authenticatable` con `HasApiTokens`. |
| Seguridad | `POST /api/login` es público y admite 6 intentos por minuto. Todo lo demás requiere `auth:sanctum` y tiene un límite de 60 peticiones por minuto. El token dura 2 horas y el logout revoca solo el token actual. |
| Acceso | Cualquier usuario autenticado tiene acceso a todo, porque no hay roles. No hay registro público. |
| Interfaz | Solo API, por decisión del proyecto. No se incluyen vistas Blade (SSR). |

La auditoría guarda quién creó el registro y quién lo modificó o eliminó por última vez. No es un historial de todos los cambios. El usuario siempre sale del token: enviar `created_by` o `updated_by` en el JSON no tiene efecto.

## Modelo de datos

| Tabla | Campos | Relación |
| --- | --- | --- |
| categorias | nombre (único), descripcion | 1 categoría : N productos |
| productos | codigo (único), nombre, precio, stock, categoria_id | N : 1 categoría |
| clientes | dni (único, opcional), nombre, telefono, email | 1 cliente : N ventas |
| ventas | numero (único), fecha, cliente_id (null = consumidor final), subtotal, impuesto, total | 1 venta : N detalles |
| detalle_ventas | venta_id, producto_id (pareja única), cantidad, precio_unitario, subtotal | Venta N:N Producto, como entidad auditada |

Todas las tablas incluyen `created_by`, `updated_by`, `deleted_by`, timestamps y `deleted_at`. Las claves foráneas usan `restrictOnDelete`.

### Reglas de negocio

- **Crear una venta:** el precio se toma del producto. El servidor calcula el subtotal, el ISV del 15 % y el total, y descuenta el stock en la misma transacción. Si no hay stock suficiente, responde 422 y no registra nada.
- **Editar una venta (PUT):** devuelve el stock de los renglones anteriores y descuenta el de los nuevos. Los renglones reemplazados se borran físicamente. Esta es una excepción documentada: el detalle no es un registro independiente y la clave única (venta, producto) impide recrearlo si quedara en la papelera.
- **Anular una venta (DELETE):** hace un borrado suave de la venta y sus detalles, y devuelve el stock. Al restaurarla se vuelve a descontar el stock, siempre que alcance.
- **Categorías:** no se puede eliminar una categoría con productos activos.
- **Productos:** no se puede restaurar un producto si su categoría está en la papelera.
- Solo se aceptan categorías, productos y clientes activos.

## Endpoints

Todos llevan el prefijo `/api`, y `{id}` es numérico. Envíe siempre `Accept: application/json`, y además `Authorization: Bearer <token>` en todas las rutas excepto login.

| Método | Ruta | Respuesta |
| --- | --- | --- |
| POST | `/login` | 200 con token · 401 · 422 · 429 |
| GET | `/me` | 200 |
| POST | `/logout` | 200 |
| GET | `/{categorias\|productos\|clientes\|ventas}` | 200 paginado (`data`, `links`, `meta`) |
| POST | `/{entidad}` | 201 · 422 |
| GET | `/{entidad}/{id}` | 200 · 404 |
| PUT | `/{entidad}/{id}` | 200 · 422 · 404 |
| DELETE | `/{entidad}/{id}` | 204 (borrado suave; en ventas, anulación) |
| POST | `/{entidad}/{id}/restaurar` | 200 · 404 · 422 |

### Parámetros de los listados

Todos los listados aceptan:

- `q`: búsqueda de hasta 100 caracteres.
- `per_page`: 10, 15, 25 o 50 resultados por página.
- `page`: número de página.
- `papelera=1`: muestra solo los registros eliminados.

Además, cada entidad tiene sus propios filtros:

| Entidad | `q` busca en | Filtros |
| --- | --- | --- |
| Categorías | nombre, descripción | `fecha_desde` y `fecha_hasta` (fecha de creación) |
| Productos | código, nombre | `categoria_id` |
| Clientes | DNI, nombre | `fecha_desde` y `fecha_hasta` (fecha de creación) |
| Ventas | número, nombre o DNI del cliente | `fecha_desde` y `fecha_hasta` (fecha de la venta), `cliente_id` |

Ejemplo de creación de una venta:

```json
{ "cliente_id": null, "items": [ { "producto_id": 1, "cantidad": 2 } ] }
```

## Postman

Importe `docs/postman/mypos.postman_collection.json` y siga estos pasos:

1. Ejecute **Autenticación › Login** con su correo y contraseña. El token se guarda solo en la variable `token`.
2. Cree en orden una categoría, un producto, un cliente y una venta. Cada petición de crear guarda su id (`categoria_id`, `producto_id`, …) para las siguientes.
3. La carpeta **Errores de ejemplo** muestra los casos 401, 422 y 404.

## Pruebas

```powershell
php artisan test
```

Las pruebas usan SQLite en memoria y no tocan su base MySQL. Cubren:

- Login, límite de intentos, 401 sin token o con token vencido, y logout que revoca el token.
- Auditoría con dos usuarios.
- Validaciones 422, unique al actualizar, 404 y 204.
- Búsqueda, filtros y paginación.
- Totales y movimientos de stock de las ventas.
- El seeder.
