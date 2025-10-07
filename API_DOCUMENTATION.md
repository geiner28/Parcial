# Laravel Phones API

## Descripción
API RESTful para gestión de teléfonos desarrollada con Laravel 11 y PostgreSQL.

## Configuración de Base de Datos
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel
DB_USERNAME=postgres
DB_PASSWORD=950430
```

## Instalación
1. Instalar dependencias: `composer install`
2. Configurar variables de entorno en `.env`
3. Ejecutar migraciones: `php artisan migrate`
4. Poblar base de datos: `php artisan db:seed --class=PhoneSeeder`
5. Iniciar servidor: `php artisan serve`

## Estructura de la Tabla Phones

| Campo | Tipo | Restricciones |
|-------|------|---------------|
| id | BIGINT | PRIMARY KEY, AUTO_INCREMENT |
| phone_brand | VARCHAR(100) | NOT NULL |
| phone_model | VARCHAR(150) | NOT NULL |
| phone_price | DOUBLE | NOT NULL, DEFAULT 0 |
| phone_display_size | INTEGER | NULLABLE |
| phone_is_smartphone | BOOLEAN | DEFAULT true |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

## Endpoints API

### Listar todos los teléfonos (Respuesta compacta)
```http
GET /api/phones
```

**Parámetros de consulta opcionales:**
- `brand`: Filtrar por marca
- `smartphones_only`: Solo smartphones (true/false)
- `min_price`: Precio mínimo
- `max_price`: Precio máximo
- `limit`: Número máximo de elementos (default: 10, máximo: 50)

**Respuesta exitosa (200):**
```json
{
    "success": true,
    "message": "Teléfonos obtenidos correctamente",
    "total": 10,
    "data": [
        {
            "pk": 1,
            "phone_brand": "Apple",
            "phone_model": "iPhone 14 Pro Max",
            "phone_price": 1299.99,
            "phone_display_size": 7,
            "phone_is_smartphone": true
        },
        {
            "pk": 2,
            "phone_brand": "Samsung",
            "phone_model": "Galaxy S23 Ultra",
            "phone_price": 1199.99,
            "phone_display_size": 7,
            "phone_is_smartphone": true
        }
    ]
}
```

### Listar teléfonos con paginación
```http
GET /api/phones-paginated
```

**Parámetros de consulta opcionales:**
- `brand`: Filtrar por marca
- `smartphones_only`: Solo smartphones (true/false)
- `min_price`: Precio mínimo
- `max_price`: Precio máximo
- `per_page`: Elementos por página (default: 15)
- `page`: Número de página

**Respuesta exitosa (200):**
```json
{
    "success": true,
    "message": "Teléfonos obtenidos correctamente",
    "data": {
        "current_page": 1,
        "data": [...],
        "total": 105,
        "per_page": 15
    }
}
```

### Crear un nuevo teléfono
```http
POST /api/phones
Content-Type: application/json
```

**Cuerpo de la petición:**
```json
{
    "phone_brand": "Samsung",
    "phone_model": "Galaxy S24",
    "phone_price": 899.99,
    "phone_display_size": 6,
    "phone_is_smartphone": true
}
```

**Respuesta exitosa (201):**
```json
{
    "success": true,
    "message": "Teléfono creado exitosamente",
    "data": {
        "pk": 106,
        "phone_brand": "Samsung",
        "phone_model": "Galaxy S24",
        "phone_price": 899.99,
        "phone_display_size": 6,
        "phone_is_smartphone": true
    }
}
```

### Obtener un teléfono específico
```http
GET /api/phones/{id}
```

**Respuesta exitosa (200):**
```json
{
    "success": true,
    "message": "Teléfono obtenido correctamente",
    "data": {
        "pk": 1,
        "phone_brand": "Apple",
        "phone_model": "iPhone 14 Pro Max",
        "phone_price": 1299.99,
        "phone_display_size": 7,
        "phone_is_smartphone": true
    }
}
```

### Actualizar un teléfono
```http
PUT /api/phones/{id}
Content-Type: application/json
```

**Cuerpo de la petición (todos los campos opcionales):**
```json
{
    "phone_brand": "Samsung",
    "phone_model": "Galaxy S24 Ultra",
    "phone_price": 1199.99
}
```

**Respuesta exitosa (200):**
```json
{
    "success": true,
    "message": "Teléfono actualizado exitosamente",
    "data": {
        "pk": 1,
        "phone_brand": "Samsung",
        "phone_model": "Galaxy S24 Ultra",
        "phone_price": 1199.99,
        "phone_display_size": 7,
        "phone_is_smartphone": true
    }
}
```

### Eliminar un teléfono
```http
DELETE /api/phones/{id}
```

**Respuesta exitosa (200):**
```json
{
    "success": true,
    "message": "Teléfono eliminado exitosamente"
}
```

## Reglas de Validación

### Para crear (POST):
- `phone_brand`: Requerido, string, máximo 100 caracteres, solo letras, espacios y guiones
- `phone_model`: Requerido, string, máximo 150 caracteres
- `phone_price`: Requerido, numérico, mínimo 0, máximo 99999999.99
- `phone_display_size`: Opcional, entero, mínimo 1, máximo 20
- `phone_is_smartphone`: Requerido, booleano

### Para actualizar (PUT):
- Todos los campos son opcionales pero cuando se envían deben cumplir las mismas reglas

## Respuestas de Error

### Errores de validación (422):
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "phone_brand": [
            "La marca del teléfono es obligatoria."
        ],
        "phone_price": [
            "El precio debe ser un valor numérico."
        ]
    }
}
```

### Recurso no encontrado (404):
```json
{
    "message": "No query results for model [App\\Models\\Phone] 999"
}
```

### Error del servidor (500):
```json
{
    "success": false,
    "message": "Error al crear el teléfono",
    "error": "Database connection failed"
}
```

## Archivos Creados/Modificados

1. **Migración**: `database/migrations/2025_09_29_032656_create_phones_table.php`
2. **Modelo**: `app/Models/Phone.php`
3. **Controlador**: `app/Http/Controllers/PhoneController.php`
4. **Form Requests**: 
   - `app/Http/Requests/StorePhoneRequest.php`
   - `app/Http/Requests/UpdatePhoneRequest.php`
5. **Factory**: `database/factories/PhoneFactory.php`
6. **Seeder**: `database/seeders/PhoneSeeder.php`
7. **Rutas**: `routes/api.php`
8. **Configuración**: `bootstrap/app.php` (habilitación de rutas API)
9. **Variables de entorno**: `.env`

## Comandos Útiles
- `php artisan migrate`: Ejecutar migraciones
- `php artisan migrate:rollback`: Revertir última migración
- `php artisan db:seed --class=PhoneSeeder`: Poblar tabla con datos de prueba
- `php artisan serve`: Iniciar servidor de desarrollo
- `php artisan route:list`: Ver todas las rutas disponibles

## Pruebas con cURL

### Listar teléfonos (respuesta compacta - 10 registros):
```bash
curl -X GET "http://localhost:8000/api/phones"
```

### Listar solo 5 teléfonos:
```bash
curl -X GET "http://localhost:8000/api/phones?limit=5"
```

### Listar teléfonos con paginación completa:
```bash
curl -X GET "http://localhost:8000/api/phones-paginated"
```

### Filtrar por marca Samsung:
```bash
curl -X GET "http://localhost:8000/api/phones?brand=Samsung&limit=5"
```

### Filtrar solo smartphones:
```bash
curl -X GET "http://localhost:8000/api/phones?smartphones_only=true&limit=5"
```

### Crear teléfono:
```bash
curl -X POST "http://localhost:8000/api/phones" \
     -H "Content-Type: application/json" \
     -d '{
       "phone_brand": "OnePlus",
       "phone_model": "11 Pro",
       "phone_price": 699.99,
       "phone_display_size": 6,
       "phone_is_smartphone": true
     }'
```

### Obtener teléfono específico:
```bash
curl -X GET "http://localhost:8000/api/phones/1"
```

### Actualizar teléfono:
```bash
curl -X PUT "http://localhost:8000/api/phones/1" \
     -H "Content-Type: application/json" \
     -d '{
       "phone_price": 599.99
     }'
```

### Eliminar teléfono:
```bash
curl -X DELETE "http://localhost:8000/api/phones/1"
```