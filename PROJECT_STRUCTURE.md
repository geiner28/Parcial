# 🏗️ ESTRUCTURA DEL PROYECTO - PRIMER PARCIAL

## 📁 Estructura de Archivos Implementados

```
books/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CategoryController.php          ✅ NUEVO - CRUD + método active()
│   │   │   └── PhoneController.php             ✅ MODIFICADO - show() con categoría
│   │   │
│   │   ├── Requests/
│   │   │   ├── StoreCategoryRequest.php        ✅ NUEVO - Validaciones de creación
│   │   │   ├── UpdateCategoryRequest.php       ✅ NUEVO - Validaciones de edición
│   │   │   ├── StorePhoneRequest.php           ✅ MODIFICADO - +category_id, +barcode
│   │   │   └── UpdatePhoneRequest.php          ✅ MODIFICADO - +category_id, +barcode
│   │   │
│   │   └── Resources/
│   │       └── PhoneResource.php               ✅ MODIFICADO - Incluye categoría
│   │
│   └── Models/
│       ├── Category.php                        ✅ NUEVO - Con relación phones()
│       └── Phone.php                           ✅ MODIFICADO - Con relación category()
│
├── database/
│   ├── factories/
│   │   ├── CategoryFactory.php                 ✅ NUEVO - Genera categorías
│   │   └── PhoneFactory.php                    ✅ MODIFICADO - +category_id, +barcode
│   │
│   ├── migrations/
│   │   ├── 2025_09_29_032656_create_phones_table.php
│   │   ├── 2025_10_06_235846_create_categories_table.php                          ✅ NUEVO
│   │   └── 2025_10_07_000043_add_category_id_and_barcode_to_phones_table.php    ✅ NUEVO
│   │
│   └── seeders/
│       ├── CategorySeeder.php                  ✅ NUEVO - 10 categorías
│       ├── PhoneSeeder.php                     ✅ EXISTENTE - 100 teléfonos
│       └── DatabaseSeeder.php                  ✅ MODIFICADO - Orden correcto
│
├── routes/
│   └── api.php                                 ✅ MODIFICADO - Rutas de categorías
│
├── PARCIAL_DOCUMENTATION.md                     ✅ NUEVO - Documentación completa
└── TESTING_GUIDE.md                            ✅ NUEVO - Guía de pruebas
```

---

## 🗂️ Diagrama de Relaciones

```
┌─────────────────────────────────────┐
│         CATEGORIES                   │
│─────────────────────────────────────│
│ id (PK)                              │
│ name (VARCHAR 100)                   │
│ description (TEXT)                   │
│ priority (INT)                       │
│ estado (BOOLEAN) ← REQUERIDO         │
│ created_at                           │
│ updated_at                           │
└──────────────┬──────────────────────┘
               │
               │ 1:N (hasMany)
               │
               ↓
┌─────────────────────────────────────┐
│           PHONES                     │
│─────────────────────────────────────│
│ id (PK)                              │
│ category_id (FK) ← NUEVO             │
│ phone_brand                          │
│ phone_model                          │
│ barcode ← NUEVO (SIN DEFAULT)        │
│ phone_price                          │
│ phone_display_size                   │
│ phone_is_smartphone                  │
│ created_at                           │
│ updated_at                           │
└─────────────────────────────────────┘
```

**Relación:** 1 Categoría → N Teléfonos (belongsTo)

---

## 🎯 Endpoints Implementados

### Categories (Nuevo Recurso API)
```
┌──────────────────────────────────────────────────────────────┐
│  ENDPOINT                          METHOD   DESCRIPCIÓN       │
├──────────────────────────────────────────────────────────────┤
│  /api/categories                   GET      Lista todas       │
│  /api/categories                   POST     Crea nueva        │
│  /api/categories/{id}              GET      Ver una           │
│  /api/categories/{id}              PUT      Actualizar        │
│  /api/categories/{id}              DELETE   Eliminar          │
│  /api/categories-active ⭐         GET      Activas+Phones    │
└──────────────────────────────────────────────────────────────┘
```

### Phones (Recurso Existente Mejorado)
```
┌──────────────────────────────────────────────────────────────┐
│  ENDPOINT                          METHOD   MEJORA            │
├──────────────────────────────────────────────────────────────┤
│  /api/phones                       GET      Normal            │
│  /api/phones                       POST     +category_id      │
│                                             +barcode          │
│  /api/phones/{id} ⭐               GET      +Categoría info   │
│  /api/phones/{id}                  PUT      +category_id      │
│                                             +barcode          │
│  /api/phones/{id}                  DELETE   Normal            │
└──────────────────────────────────────────────────────────────┘
```

---

## 📋 Validaciones Implementadas

### StoreCategoryRequest
```php
┌─────────────────────────────────────────────────────┐
│ CAMPO         │ REGLAS                               │
├─────────────────────────────────────────────────────┤
│ name          │ required|string|max:100|unique       │
│ description   │ nullable|string|max:1000             │
│ priority      │ nullable|integer|min:0|max:100       │
│ estado        │ required|boolean                     │
└─────────────────────────────────────────────────────┘
```

### UpdateCategoryRequest
```php
┌─────────────────────────────────────────────────────┐
│ CAMPO         │ REGLAS                               │
├─────────────────────────────────────────────────────┤
│ name          │ sometimes|required|string|unique     │
│ description   │ nullable|string|max:1000             │
│ priority      │ nullable|integer|min:0|max:100       │
│ estado        │ sometimes|required|boolean           │
└─────────────────────────────────────────────────────┘
```

### StorePhoneRequest (Actualizado)
```php
┌─────────────────────────────────────────────────────────────┐
│ CAMPO             │ REGLAS                                   │
├─────────────────────────────────────────────────────────────┤
│ category_id ⭐    │ required|integer|exists:categories,id    │
│ phone_brand       │ required|string|max:100|regex            │
│ phone_model       │ required|string|max:150                  │
│ barcode ⭐        │ required|string|max:50|unique|regex      │
│ phone_price       │ required|numeric|min:0                   │
│ phone_display_size│ nullable|integer|min:1|max:20            │
│ phone_is_smartphone│required|boolean                         │
└─────────────────────────────────────────────────────────────┘
```

**Validación Especial `exists:categories,id`:**
- ✅ Verifica que el category_id exista en la tabla categories
- ✅ Rechaza IDs inválidos
- ✅ Mensaje personalizado: "La categoría seleccionada no existe"

---

## 🔄 Flujo de Datos

### Crear un Teléfono con Categoría
```
1. Cliente envía POST /api/phones
   {
     "category_id": 1,
     "barcode": "XYZ123",
     ...
   }
   ↓
2. StorePhoneRequest valida:
   - category_id existe? ✓
   - barcode único? ✓
   - otros campos? ✓
   ↓
3. PhoneController::store()
   - Crea el teléfono
   - Asocia con categoría
   ↓
4. Responde con JSON
   {
     "success": true,
     "data": {...}
   }
```

### Ver Teléfono con Categoría
```
1. Cliente envía GET /api/phones/1
   ↓
2. PhoneController::show()
   - Busca el teléfono (route model binding)
   - $phone->load('category') ← Eager loading
   ↓
3. PhoneResource formatea datos
   - Incluye información completa de categoría
   ↓
4. Responde con JSON incluyendo:
   {
     "data": {
       "id": 1,
       "category": {
         "id": 1,
         "name": "...",
         "estado": true,
         ...
       },
       "phone_brand": "...",
       ...
     }
   }
```

### Categorías Activas con Teléfonos
```
1. Cliente envía GET /api/categories-active
   ↓
2. CategoryController::active()
   - Category::where('estado', true)
   - ->with('phones') ← Eager loading
   - ->get()
   ↓
3. Responde con JSON:
   {
     "data": [
       {
         "id": 1,
         "name": "Smartphones",
         "estado": true,
         "phones": [
           {...},
           {...}
         ]
       },
       ...
     ]
   }
```

---

## 🧪 Factory y Seeder Flow

```
DatabaseSeeder::run()
    │
    ├─→ CategorySeeder::run()
    │       │
    │       └─→ CategoryFactory (10 veces)
    │               └─→ Crea categorías con:
    │                   - name único
    │                   - description faker
    │                   - priority random (0-100)
    │                   - estado random (80% true)
    │
    └─→ PhoneSeeder::run()
            │
            └─→ PhoneFactory (100 veces)
                    └─→ Crea teléfonos con:
                        - category_id ← Category::inRandomOrder()
                        - barcode único
                        - datos faker
```

**ORDEN CRÍTICO:** CategorySeeder ANTES de PhoneSeeder
(Phone depende de Category por FK)

---

## 📊 Modelo de Datos Detallado

### Category Model
```php
class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'priority',
        'estado',
    ];

    protected $casts = [
        'priority' => 'integer',
        'estado' => 'boolean',      ← Requerido
    ];

    // Relación 1:N
    public function phones()
    {
        return $this->hasMany(Phone::class);
    }
}
```

### Phone Model (Actualizado)
```php
class Phone extends Model
{
    protected $fillable = [
        'category_id',              ← NUEVO
        'phone_brand',
        'phone_model',
        'barcode',                  ← NUEVO
        'phone_price',
        'phone_display_size',
        'phone_is_smartphone',
    ];

    // Relación N:1
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
```

---

## ✅ Cumplimiento de Requerimientos

```
┌────────────────────────────────────────────────┬─────────┐
│ REQUERIMIENTO                                  │ ESTADO  │
├────────────────────────────────────────────────┼─────────┤
│ 1. Tabla Categories con 4+ tipos de datos     │   ✅    │
│    - Campo estado (boolean)                    │   ✅    │
├────────────────────────────────────────────────┼─────────┤
│ 2. CRUD completo de Categorías                 │   ✅    │
│    - index, store, show, update, destroy       │   ✅    │
├────────────────────────────────────────────────┼─────────┤
│ 3. Form Requests separados                     │   ✅    │
│    - StoreCategoryRequest                      │   ✅    │
│    - UpdateCategoryRequest                     │   ✅    │
├────────────────────────────────────────────────┼─────────┤
│ 4. Relación 1:N                                │   ✅    │
│    4.1. Migración con FK category_id           │   ✅    │
│    4.2. Campo barcode SIN default              │   ✅    │
│    4.3. CRUD Phones funciona                   │   ✅    │
├────────────────────────────────────────────────┼─────────┤
│ 5. Relaciones Eloquent                         │   ✅    │
│    5.1. Métodos en modelos                     │   ✅    │
│    5.2. Validación exists:categories,id        │   ✅    │
├────────────────────────────────────────────────┼─────────┤
│ 6. Show de Phone con info de Category          │   ✅    │
├────────────────────────────────────────────────┼─────────┤
│ 7. Factory y Seeder                            │   ✅    │
│    7.1. CategoryFactory                        │   ✅    │
│    7.2. PhoneFactory actualizado               │   ✅    │
│    7.3. Seeders en orden correcto              │   ✅    │
├────────────────────────────────────────────────┼─────────┤
│ 8. Método adicional: categorías activas        │   ✅    │
│    - Filtra estado=true                        │   ✅    │
│    - Incluye phones relacionados               │   ✅    │
└────────────────────────────────────────────────┴─────────┘
```

---

## 🚀 Comandos Rápidos

```bash
# Configurar proyecto
php artisan migrate:fresh --seed

# Ver rutas
php artisan route:list --path=api

# Iniciar servidor
php artisan serve

# Limpiar caché
php artisan optimize:clear

# Regenerar autoload
composer dump-autoload
```

---

## 📚 Documentación Adicional

- **PARCIAL_DOCUMENTATION.md** - Documentación completa del proyecto
- **TESTING_GUIDE.md** - Guía de pruebas de endpoints
- **API_DOCUMENTATION.md** - Documentación de API existente (si existe)

---

**Proyecto:** Laravel API - Primer Parcial  
**Alumno:** [Tu nombre]  
**Fecha:** 6 de octubre de 2025  
**Estado:** ✅ COMPLETADO - 100%
