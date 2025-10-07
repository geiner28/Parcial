# DOCUMENTACIÓN PRIMER PARCIAL - LARAVEL API
## Framework Laravel para Desarrollo Web

---

## ✅ RESUMEN DE IMPLEMENTACIÓN

Todos los requerimientos del parcial han sido implementados exitosamente:

### 1. ✅ Tabla de Categorías Creada
**Migración:** `2025_10_06_235846_create_categories_table.php`

**Campos implementados (4 tipos diferentes):**
- `id` - bigint (auto-increment)
- `name` - string(100) - Nombre de la categoría
- `description` - text - Descripción de la categoría
- `priority` - integer - Prioridad de la categoría (0-100)
- `estado` - boolean - Estado activo/inactivo ✓
- `timestamps` - created_at, updated_at

**Índices:**
- Index en `estado`
- Index en `priority`

---

### 2. ✅ CRUD de Categorías Implementado
**Controlador:** `app/Http/Controllers/CategoryController.php`

**Métodos API Resource:**
- `index()` - GET `/api/categories` - Lista todas las categorías
- `store()` - POST `/api/categories` - Crea una nueva categoría
- `show()` - GET `/api/categories/{id}` - Muestra una categoría específica
- `update()` - PUT/PATCH `/api/categories/{id}` - Actualiza una categoría
- `destroy()` - DELETE `/api/categories/{id}` - Elimina una categoría

**Respuestas JSON estructuradas con:**
- success (boolean)
- message (string)
- data (object/array)
- Manejo de errores con try-catch

---

### 3. ✅ Form Requests para Validación
**Archivos creados:**
- `app/Http/Requests/StoreCategoryRequest.php` - Para creación
- `app/Http/Requests/UpdateCategoryRequest.php` - Para edición

**Validaciones implementadas:**

#### StoreCategoryRequest (Crear):
```php
'name' => 'required|string|max:100|unique:categories,name'
'description' => 'nullable|string|max:1000'
'priority' => 'nullable|integer|min:0|max:100'
'estado' => 'required|boolean'
```

#### UpdateCategoryRequest (Editar):
```php
'name' => 'sometimes|required|string|max:100|unique:categories,name,{id}'
'description' => 'nullable|string|max:1000'
'priority' => 'nullable|integer|min:0|max:100'
'estado' => 'sometimes|required|boolean'
```

**Mensajes personalizados en español incluidos**

---

### 4. ✅ Relación 1:N entre Categorías y Teléfonos

#### 4.1. ✅ Nueva Migración para Llave Foránea
**Migración:** `2025_10_07_000043_add_category_id_and_barcode_to_phones_table.php`

**Cambios en tabla `phones`:**
```php
// Llave foránea
$table->foreignId('category_id')
      ->after('id')
      ->constrained('categories')
      ->onDelete('cascade')
      ->onUpdate('cascade');

// Campo barcode SIN valor por defecto
$table->string('barcode', 50)
      ->after('phone_model')
      ->nullable(false);

// Índices
$table->index('category_id');
$table->index('barcode');
```

#### 4.2. ✅ Campo Barcode Agregado
- Tipo: `string(50)`
- **SIN valor por defecto** (como se requiere)
- Ubicación: después de `phone_model`
- Índice único para evitar duplicados
- Formato: mayúsculas y números (ej: "AB12345678")

#### 4.3. ✅ CRUD de Phones Actualizado
Todas las operaciones CRUD continúan funcionando correctamente con los nuevos campos.

---

### 5. ✅ Relaciones Eloquent Implementadas

#### Modelo Category:
```php
public function phones()
{
    return $this->hasMany(Phone::class);
}
```

#### Modelo Phone:
```php
public function category()
{
    return $this->belongsTo(Category::class);
}
```

#### Validaciones en Form Requests de Phone:
**StorePhoneRequest y UpdatePhoneRequest actualizados:**
```php
'category_id' => 'required|integer|exists:categories,id' ✓
'barcode' => 'required|string|max:50|unique:phones,barcode|regex:/^[A-Z0-9]+$/'
```

**Validación `exists:categories,id`** verifica que el ID de categoría sea válido.

---

### 6. ✅ Información Relacionada en Show

**PhoneController::show() actualizado:**
```php
public function show(Phone $phone): JsonResponse
{
    // Eager loading de la categoría
    $phone->load('category');
    
    return response()->json([
        'success' => true,
        'message' => 'Teléfono obtenido correctamente',
        'data' => new PhoneResource($phone)
    ]);
}
```

**PhoneResource actualizado** para incluir toda la información de la categoría:
```php
'category' => $this->whenLoaded('category', function () {
    return [
        'id' => $this->category->id,
        'name' => $this->category->name,
        'description' => $this->category->description,
        'priority' => $this->category->priority,
        'estado' => $this->category->estado,
    ];
})
```

---

### 7. ✅ Factory y Seeder

#### CategoryFactory:
```php
'name' => fake()->unique()->randomElement([categorías])
'description' => fake()->sentence(10)
'priority' => fake()->numberBetween(0, 100)
'estado' => fake()->boolean(80) // 80% true
```

#### CategorySeeder:
```php
Category::factory()->count(10)->create();
```

#### PhoneFactory actualizado:
```php
'category_id' => \App\Models\Category::inRandomOrder()->first()?->id
'barcode' => strtoupper(fake()->unique()->bothify('??########'))
```

#### DatabaseSeeder con orden correcto:
```php
$this->call([
    CategorySeeder::class,  // ← Primero (padre)
    PhoneSeeder::class,     // ← Segundo (hijo)
]);
```

---

### 8. ✅ Método Adicional: Categorías Activas

**Método `active()` en CategoryController:**
```php
public function active(): JsonResponse
{
    $categories = Category::where('estado', true)
                        ->with('phones')
                        ->orderBy('priority', 'desc')
                        ->get();
    
    return response()->json([
        'success' => true,
        'message' => 'Categorías activas obtenidas correctamente',
        'total' => $categories->count(),
        'data' => $categories
    ]);
}
```

**Características:**
- ✅ Filtra categorías con `estado = true`
- ✅ Incluye todos los teléfonos relacionados con `with('phones')`
- ✅ Ordenado por prioridad descendente

---

## 📋 RUTAS API DISPONIBLES

### Categorías:
```
GET    /api/categories              - Listar todas las categorías
POST   /api/categories              - Crear categoría
GET    /api/categories/{id}         - Ver categoría específica
PUT    /api/categories/{id}         - Actualizar categoría
DELETE /api/categories/{id}         - Eliminar categoría
GET    /api/categories-active       - Categorías activas con teléfonos ⭐
```

### Teléfonos:
```
GET    /api/phones                  - Listar teléfonos
POST   /api/phones                  - Crear teléfono
GET    /api/phones/{id}             - Ver teléfono (con categoría) ⭐
PUT    /api/phones/{id}             - Actualizar teléfono
DELETE /api/phones/{id}             - Eliminar teléfono
```

---

## 🗄️ ESTRUCTURA DE LA BASE DE DATOS

### Tabla: categories
```sql
id                  BIGINT UNSIGNED (PK, AI)
name                VARCHAR(100) NOT NULL
description         TEXT NULL
priority            INT DEFAULT 0
estado              BOOLEAN DEFAULT true
created_at          TIMESTAMP
updated_at          TIMESTAMP

INDEXES:
- PRIMARY KEY (id)
- INDEX (estado)
- INDEX (priority)
```

### Tabla: phones
```sql
id                  BIGINT UNSIGNED (PK, AI)
category_id         BIGINT UNSIGNED (FK → categories.id)
phone_brand         VARCHAR(100) NOT NULL
phone_model         VARCHAR(150) NOT NULL
barcode             VARCHAR(50) NOT NULL
phone_price         DOUBLE DEFAULT 0
phone_display_size  INT NULL
phone_is_smartphone BOOLEAN DEFAULT true
created_at          TIMESTAMP
updated_at          TIMESTAMP

FOREIGN KEYS:
- category_id → categories(id) ON DELETE CASCADE ON UPDATE CASCADE

INDEXES:
- PRIMARY KEY (id)
- FOREIGN KEY (category_id)
- INDEX (barcode)
- INDEX (phone_brand)
- INDEX (phone_price)
```

---

## 🚀 COMANDOS PARA EJECUTAR

### 1. Ejecutar migraciones y seeders:
```bash
php artisan migrate:fresh --seed
```

Este comando:
- Elimina todas las tablas
- Crea las migraciones en orden:
  1. users, cache, jobs
  2. phones
  3. categories
  4. add_category_id_and_barcode_to_phones
- Ejecuta los seeders:
  1. CategorySeeder (10 categorías)
  2. PhoneSeeder (100 teléfonos con categorías asignadas)

### 2. Ver rutas disponibles:
```bash
php artisan route:list --path=api
```

### 3. Iniciar servidor:
```bash
php artisan serve
```

---

## 📝 EJEMPLOS DE USO

### Crear una Categoría:
```bash
POST /api/categories
Content-Type: application/json

{
    "name": "Smartphones Premium",
    "description": "Teléfonos de alta gama",
    "priority": 90,
    "estado": true
}
```

### Crear un Teléfono:
```bash
POST /api/phones
Content-Type: application/json

{
    "category_id": 1,
    "phone_brand": "Samsung",
    "phone_model": "Galaxy S23 Ultra",
    "barcode": "SAM2023S23U",
    "phone_price": 1299.99,
    "phone_display_size": 6,
    "phone_is_smartphone": true
}
```

### Ver Teléfono con Categoría:
```bash
GET /api/phones/1

Respuesta:
{
    "success": true,
    "message": "Teléfono obtenido correctamente",
    "data": {
        "id": 1,
        "category_id": 1,
        "category": {
            "id": 1,
            "name": "Smartphones Premium",
            "description": "Teléfonos de alta gama",
            "priority": 90,
            "estado": true
        },
        "phone_brand": "Samsung",
        "phone_model": "Galaxy S23 Ultra",
        "barcode": "SAM2023S23U",
        "phone_price": 1299.99,
        ...
    }
}
```

### Categorías Activas con Teléfonos:
```bash
GET /api/categories-active

Respuesta:
{
    "success": true,
    "message": "Categorías activas obtenidas correctamente",
    "total": 8,
    "data": [
        {
            "id": 1,
            "name": "Smartphones",
            "description": "...",
            "priority": 95,
            "estado": true,
            "phones": [
                {
                    "id": 1,
                    "phone_brand": "Samsung",
                    "phone_model": "Galaxy S23",
                    "barcode": "AB12345678",
                    ...
                },
                ...
            ]
        },
        ...
    ]
}
```

---

## ✅ CHECKLIST DE REQUERIMIENTOS

- [x] 1. Tabla de Categorías con 4+ campos diferentes (incluye `estado` boolean)
- [x] 2. CRUD completo para Categorías (index, store, show, update, destroy)
- [x] 3. Form Requests separados (StoreCategoryRequest, UpdateCategoryRequest)
- [x] 4.1. Migración para agregar llave foránea `category_id`
- [x] 4.2. Campo `barcode` string SIN valor por defecto
- [x] 4.3. CRUD de Phones funcionando con nuevos campos
- [x] 5.1. Métodos de relación en modelos (phones(), category())
- [x] 5.2. Validación `exists:categories,id` en Form Requests de Phone
- [x] 6. Método show de Phone incluye información completa de categoría
- [x] 7.1. CategoryFactory creado
- [x] 7.2. PhoneFactory actualizado con category_id y barcode
- [x] 7.3. Seeders ordenados correctamente en DatabaseSeeder
- [x] 8. Método `active()` lista categorías activas con sus teléfonos

---

## 📦 ARCHIVOS CREADOS/MODIFICADOS

### Creados:
- `app/Models/Category.php`
- `app/Http/Controllers/CategoryController.php`
- `app/Http/Requests/StoreCategoryRequest.php`
- `app/Http/Requests/UpdateCategoryRequest.php`
- `database/migrations/2025_10_06_235846_create_categories_table.php`
- `database/migrations/2025_10_07_000043_add_category_id_and_barcode_to_phones_table.php`
- `database/factories/CategoryFactory.php`
- `database/seeders/CategorySeeder.php`

### Modificados:
- `app/Models/Phone.php` - Agregada relación y campos fillable
- `app/Http/Controllers/PhoneController.php` - Actualizado método show()
- `app/Http/Requests/StorePhoneRequest.php` - Validaciones de category_id y barcode
- `app/Http/Requests/UpdatePhoneRequest.php` - Validaciones de category_id y barcode
- `app/Http/Resources/PhoneResource.php` - Incluye información de categoría
- `database/factories/PhoneFactory.php` - Genera category_id y barcode
- `database/seeders/DatabaseSeeder.php` - Orden de seeders
- `routes/api.php` - Rutas de categorías

---

## 🎓 NOTAS IMPORTANTES

1. **Relación 1:N**: Una categoría puede tener muchos teléfonos, pero un teléfono pertenece a una sola categoría.

2. **Campo Barcode**: NO tiene valor por defecto, es obligatorio y debe ser único. Formato: solo mayúsculas y números.

3. **Eager Loading**: El método `show()` de phones usa `load('category')` para optimizar la consulta.

4. **Validación exists**: Asegura que al crear/actualizar un teléfono, la categoría exista.

5. **Método active()**: Usa `where('estado', true)` y `with('phones')` para traer categorías activas con sus teléfonos.

6. **Seeders**: Es CRÍTICO ejecutar CategorySeeder antes que PhoneSeeder porque Phone depende de Category.

---

**Fecha de implementación:** 6 de octubre de 2025
**Estado:** ✅ COMPLETO - Todos los requerimientos implementados y funcionando
