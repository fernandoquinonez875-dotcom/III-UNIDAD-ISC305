# API de Estudiantes - III-UNIDAD-ISC305

API REST en Laravel para gestionar estudiantes (CRUD) con respuestas JSON.
Asignatura: ISC-305 Programación Web.

## Requisitos

- PHP 8.3 o superior con la extensión `pdo_mysql`
- Composer 2
- Git
- MySQL
- Postman

## Ubicación del proyecto

El código de la API está en la carpeta `backend`.

## Configuración de MySQL

1. Crear la base de datos:

```sql
CREATE DATABASE isc305_unidad3
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Copiar `.env.example` como `.env` y configurar:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=isc305_unidad3
DB_USERNAME=su_usuario_mysql
DB_PASSWORD="su_clave_mysql"
```

## Instalación y ejecución

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

En Windows (PowerShell) use `copy .env.example .env` en lugar de `cp`.

La API queda disponible en `http://127.0.0.1:8000`.

## Endpoints

| Método | Ruta | Descripción | Código esperado |
|---|---|---|---|
| GET | /api/hola | Mensaje de bienvenida | 200 |
| GET | /api/estudiantes | Lista de estudiantes | 200 |
| GET | /api/estudiantes/{id} | Consulta un estudiante | 200 / 404 |
| POST | /api/estudiantes | Crea un estudiante | 201 / 422 |
| PUT | /api/estudiantes/{id} | Actualiza un estudiante | 200 / 404 / 422 |
| DELETE | /api/estudiantes/{id} | Elimina un estudiante | 204 / 404 |

Enviar siempre el header `Accept: application/json`.

## Campos de Estudiante

| Campo | Regla |
|---|---|
| dni | 13 dígitos, único |
| nombre | texto, máximo 100 caracteres |
| fecha_nacimiento | fecha válida, no futura |

Ejemplo de cuerpo para POST y PUT:

```json
{
    "dni": "0000000000001",
    "nombre": "Ana López",
    "fecha_nacimiento": "2000-05-15"
}
```

## Autor

Su nombre y número de cuenta