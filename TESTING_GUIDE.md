# GUÍA DE PRUEBAS - API ENDPOINTS
## Primer Parcial - Laravel API

---

## 🔧 PREPARACIÓN

### 1. Ejecutar migraciones y seeders:
```bash
cd /Users/geinermartinezmoscoso/Desktop/books
php artisan migrate:fresh --seed
```

### 2. Iniciar servidor:
```bash
php artisan serve
```

El servidor estará disponible en: `http://localhost:8000`

---

## 📝 PRUEBAS DE ENDPOINTS - CATEGORÍAS

### 1. Listar Todas las Categorías
```bash
GET http://localhost:8000/api/categories
```

**Respuesta esperada:**
```json
{
    "success": true,
    "message": "Categorías obtenidas correctamente",
    "total": 10,
    "data": [...]
}
```

---

### 2. Crear una Categoría
```bash
POST http://localhost:8000/api/categories
Content-Type: application/json

{
    "name": "Smartphones Gama Alta",
    "description": "Teléfonos premium de última generación",
    "priority": 95,
    "estado": true
}
```

**Respuesta esperada:**
```json
{
    "success": true,
    "message": "Categoría creada exitosamente",
    "data": {
        "id": 11,
        "name": "Smartphones Gama Alta",
        "description": "Teléfonos premium de última generación",
        "priority": 95,
        "estado": true,
        "created_at": "2025-10-06T...",
        "updated_at": "2025-10-06T..."
    }
}
```

---

### 3. Ver una Categoría Específica
```bash
GET http://localhost:8000/api/categories/1
```

**Respuesta esperada:**
```json
{
    "success": true,
    "message": "Categoría obtenida correctamente",
    "data": {
        "id": 1,
        "name": "Smartphones",
        "description": "...",
        "priority": 85,
        "estado": true,
        "created_at": "...",
        "updated_at": "..."
    }
}
```

---

### 4. Actualizar una Categoría
```bash
PUT http://localhost:8000/api/categories/1
Content-Type: application/json

{
    "name": "Smartphones Actualizados",
    "priority": 100
}
```

**Respuesta esperada:**
```json
{
    "success": true,
    "message": "Categoría actualizada exitosamente",
    "data": {
        "id": 1,
        "name": "Smartphones Actualizados",
        "description": "...",
        "priority": 100,
        "estado": true,
        "created_at": "...",
        "updated_at": "..."
    }
}
```

---

### 5. Eliminar una Categoría
```bash
DELETE http://localhost:8000/api/categories/10
```

**Respuesta esperada:**
```json
{
    "success": true,
    "message": "Categoría 'Audio' eliminada exitosamente"
}
```

**NOTA:** Si la categoría tiene teléfonos asociados, serán eliminados en cascada.

---

### 6. ⭐ Categorías Activas con Teléfonos (Método Adicional)
```bash
GET http://localhost:8000/api/categories-active
```

**Respuesta esperada:**
```json
{
    "success": true,
    "message": "Categorías activas obtenidas correctamente",
    "total": 8,
    "data": [
        {
            "id": 1,
            "name": "Smartphones",
            "description": "...",
            "priority": 85,
            "estado": true,
            "created_at": "...",
            "updated_at": "...",
            "phones": [
                {
                    "id": 1,
                    "category_id": 1,
                    "phone_brand": "Samsung",
                    "phone_model": "Galaxy S23",
                    "barcode": "AB12345678",
                    "phone_price": 899.99,
                    "phone_display_size": 6,
                    "phone_is_smartphone": true,
                    "created_at": "...",
                    "updated_at": "..."
                },
                ...
            ]
        },
        ...
    ]
}
```

**Verificar:**
- ✅ Solo muestra categorías con `estado = true`
- ✅ Cada categoría incluye todos sus teléfonos relacionados
- ✅ Ordenadas por prioridad descendente

---

## 📱 PRUEBAS DE ENDPOINTS - TELÉFONOS

### 1. Listar Todos los Teléfonos
```bash
GET http://localhost:8000/api/phones
```

**Respuesta esperada:**
```json
{
    "success": true,
    "message": "Teléfonos obtenidos correctamente",
    "total": 100,
    "data": [...]
}
```

---

### 2. Crear un Teléfono (CON category_id y barcode)
```bash
POST http://localhost:8000/api/phones
Content-Type: application/json

{
    "category_id": 1,
    "phone_brand": "Apple",
    "phone_model": "iPhone 15 Pro Max",
    "barcode": "APL2024I15PM",
    "phone_price": 1299.99,
    "phone_display_size": 6,
    "phone_is_smartphone": true
}
```

**Respuesta esperada:**
```json
{
    "success": true,
    "message": "Teléfono creado exitosamente",
    "data": {
        "id": 101,
        "category_id": 1,
        "phone_brand": "Apple",
        "phone_model": "iPhone 15 Pro Max",
        "barcode": "APL2024I15PM",
        "phone_price": 1299.99,
        "phone_display_size": 6,
        "phone_is_smartphone": true,
        "created_at": "...",
        "updated_at": "..."
    }
}
```

---

### 3. ⭐ Ver un Teléfono (CON información de categoría)
```bash
GET http://localhost:8000/api/phones/1
```

**Respuesta esperada:**
```json
{
    "success": true,
    "message": "Teléfono obtenido correctamente",
    "data": {
        "id": 1,
        "category_id": 1,
        "category": {
            "id": 1,
            "name": "Smartphones",
            "description": "...",
            "priority": 85,
            "estado": true
        },
        "phone_brand": "Samsung",
        "phone_model": "Galaxy S23",
        "barcode": "AB12345678",
        "phone_price": 899.99,
        "phone_display_size": 6,
        "phone_is_smartphone": true,
        "created_at": "...",
        "updated_at": "..."
    }
}
```

**Verificar:**
- ✅ El objeto `category` incluye toda la información de la categoría
- ✅ Los campos `category_id` y `barcode` están presentes

---

### 4. Actualizar un Teléfono
```bash
PUT http://localhost:8000/api/phones/1
Content-Type: application/json

{
    "phone_price": 799.99,
    "barcode": "SAM2024GS23"
}
```

**Respuesta esperada:**
```json
{
    "success": true,
    "message": "Teléfono actualizado exitosamente",
    "data": {
        "id": 1,
        "category_id": 1,
        "phone_brand": "Samsung",
        "phone_model": "Galaxy S23",
        "barcode": "SAM2024GS23",
        "phone_price": 799.99,
        ...
    }
}
```

---

### 5. Eliminar un Teléfono
```bash
DELETE http://localhost:8000/api/phones/100
```

**Respuesta esperada:**
```json
{
    "success": true,
    "message": "Teléfono 'Galaxy S23' eliminado exitosamente"
}
```

---

## ❌ PRUEBAS DE VALIDACIÓN

### Prueba 1: Crear Categoría sin nombre (DEBE FALLAR)
```bash
POST http://localhost:8000/api/categories
Content-Type: application/json

{
    "description": "Sin nombre",
    "priority": 50
}
```

**Error esperado:**
```json
{
    "message": "El nombre de la categoría es obligatorio",
    "errors": {
        "name": ["El nombre de la categoría es obligatorio"],
        "estado": ["El estado es obligatorio"]
    }
}
```

---

### Prueba 2: Crear Teléfono con category_id inválido (DEBE FALLAR)
```bash
POST http://localhost:8000/api/phones
Content-Type: application/json

{
    "category_id": 999,
    "phone_brand": "Test",
    "phone_model": "Model X",
    "barcode": "TEST123456",
    "phone_price": 100,
    "phone_is_smartphone": true
}
```

**Error esperado:**
```json
{
    "message": "La categoría seleccionada no existe",
    "errors": {
        "category_id": ["La categoría seleccionada no existe"]
    }
}
```

---

### Prueba 3: Crear Teléfono sin barcode (DEBE FALLAR)
```bash
POST http://localhost:8000/api/phones
Content-Type: application/json

{
    "category_id": 1,
    "phone_brand": "Test",
    "phone_model": "Model X",
    "phone_price": 100,
    "phone_is_smartphone": true
}
```

**Error esperado:**
```json
{
    "message": "El código de barras es obligatorio",
    "errors": {
        "barcode": ["El código de barras es obligatorio"]
    }
}
```

---

### Prueba 4: Crear Teléfono con barcode duplicado (DEBE FALLAR)
```bash
POST http://localhost:8000/api/phones
Content-Type: application/json

{
    "category_id": 1,
    "phone_brand": "Test",
    "phone_model": "Model X",
    "barcode": "AB12345678",
    "phone_price": 100,
    "phone_is_smartphone": true
}
```

**Error esperado:**
```json
{
    "message": "Este código de barras ya está registrado",
    "errors": {
        "barcode": ["Este código de barras ya está registrado"]
    }
}
```

---

### Prueba 5: Crear Categoría con nombre duplicado (DEBE FALLAR)
```bash
POST http://localhost:8000/api/categories
Content-Type: application/json

{
    "name": "Smartphones",
    "description": "Duplicado",
    "priority": 50,
    "estado": true
}
```

**Error esperado:**
```json
{
    "message": "Ya existe una categoría con ese nombre",
    "errors": {
        "name": ["Ya existe una categoría con ese nombre"]
    }
}
```

---

## 🧪 COMANDOS DE PRUEBA CON CURL

### Crear Categoría:
```bash
curl -X POST http://localhost:8000/api/categories \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Prueba CURL",
    "description": "Categoría de prueba",
    "priority": 50,
    "estado": true
  }'
```

### Listar Categorías:
```bash
curl -X GET http://localhost:8000/api/categories
```

### Ver Categorías Activas:
```bash
curl -X GET http://localhost:8000/api/categories-active
```

### Crear Teléfono:
```bash
curl -X POST http://localhost:8000/api/phones \
  -H "Content-Type: application/json" \
  -d '{
    "category_id": 1,
    "phone_brand": "Test",
    "phone_model": "CURL Test",
    "barcode": "CURL123456",
    "phone_price": 299.99,
    "phone_display_size": 5,
    "phone_is_smartphone": true
  }'
```

### Ver Teléfono con Categoría:
```bash
curl -X GET http://localhost:8000/api/phones/1
```

---

## 📊 VERIFICACIÓN DE REQUERIMIENTOS

Después de ejecutar las pruebas, verificar:

### ✅ Checklist de Pruebas:
- [ ] Todas las operaciones CRUD de Categorías funcionan
- [ ] Todas las operaciones CRUD de Teléfonos funcionan
- [ ] El endpoint `categories-active` muestra solo categorías con estado=true
- [ ] El endpoint `categories-active` incluye teléfonos relacionados
- [ ] El método `show` de teléfonos incluye información completa de categoría
- [ ] La validación `exists:categories,id` rechaza IDs inválidos
- [ ] El campo `barcode` es obligatorio y no acepta duplicados
- [ ] Las validaciones de Form Requests funcionan correctamente
- [ ] Los mensajes de error están en español
- [ ] La relación 1:N funciona correctamente (Category hasMany Phones)

---

## 🐛 SOLUCIÓN DE PROBLEMAS

### Error: "SQLSTATE[42S02]: Base table or view not found"
**Solución:**
```bash
php artisan migrate:fresh --seed
```

### Error: "Class 'App\Models\Category' not found"
**Solución:** Verificar que el archivo `app/Models/Category.php` existe.

### Error: "Target class [CategoryController] does not exist"
**Solución:**
```bash
composer dump-autoload
```

### Los seeders no crean categorías:
**Solución:** Verificar que CategorySeeder se ejecuta antes que PhoneSeeder en DatabaseSeeder.

---

## 📈 DATOS DE PRUEBA GENERADOS

Después de ejecutar `php artisan migrate:fresh --seed`:

- **Categorías:** 10 registros
- **Teléfonos:** 100 registros (todos con category_id y barcode)
- **Usuarios:** 1 usuario de prueba

**Distribución aproximada:**
- Smartphones: ~85 registros
- Teléfonos básicos: ~10 registros
- Teléfonos premium: ~10 registros

Todos los teléfonos tienen:
- ✅ category_id asignado (relación con categoría)
- ✅ barcode único generado automáticamente

---

**Última actualización:** 6 de octubre de 2025
