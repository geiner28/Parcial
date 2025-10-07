# 📱 Phones & Categories API - Laravel Project

<p align="center">
<img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
<a href="https://github.com/geiner28/phones-laravel"><img src="https://img.shields.io/badge/version-2.0.0-blue.svg" alt="Version"></a>
<a href="https://github.com/geiner28/phones-laravel"><img src="https://img.shields.io/badge/Laravel-11.x-red.svg" alt="Laravel Version"></a>
<a href="https://github.com/geiner28/phones-laravel"><img src="https://img.shields.io/badge/PHP-8.4+-purple.svg" alt="PHP Version"></a>
<a href="https://github.com/geiner28/phones-laravel/blob/main/LICENSE"><img src="https://img.shields.io/badge/license-MIT-green.svg" alt="License"></a>
</p>

## 📖 Descripción

**Phones & Categories API** es una aplicación web completa desarrollada en Laravel 11 que proporciona una API REST para la gestión de un catálogo de teléfonos móviles con sistema de categorización. El proyecto incluye relaciones entre tablas, validaciones avanzadas, y una arquitectura robusta siguiendo las mejores prácticas de Laravel.

### ✨ Características Principales

- 🔧 **API REST completa** con operaciones CRUD para Teléfonos y Categorías
- 📂 **Sistema de Categorías** con relaciones 1:N
- 🏷️ **Códigos de Barras** únicos para cada teléfono
- 🎨 **Interfaz gráfica moderna** para administración
- 🔍 **Sistema de búsqueda y filtrado avanzado**
- 📊 **Endpoint especial** para categorías activas con teléfonos relacionados
- ✅ **Validaciones robustas** con Form Requests personalizados
- 🏭 **Factory y Seeders** para datos de prueba realistas
- 📚 **Documentación completa** del proyecto y API
- 🔐 **Validación de relaciones** con exists:categories,id

## 🆕 Actualización v2.0.0 - Primer Parcial

### Nuevas Funcionalidades:

1. **Sistema de Categorías:**
   - CRUD completo para categorías
   - Campo `estado` (boolean) para categorías activas/inactivas
   - Priorización de categorías
   
2. **Relaciones de Base de Datos:**
   - Relación 1:N entre Categorías y Teléfonos
   - Llave foránea con cascada
   - Eager loading optimizado

3. **Códigos de Barras:**
   - Campo único para cada teléfono
   - Validación de formato (mayúsculas + números)
   - Sin valor por defecto

4. **Endpoints Nuevos:**
   - `/api/categories` - CRUD de categorías
   - `/api/categories-active` - Categorías activas con teléfonos
   - `/api/phones/{id}` ahora incluye información completa de categoría

5. **Validaciones Mejoradas:**
   - Form Requests separados para crear y editar
   - Validación exists para relaciones
   - Mensajes personalizados en español

## 🚀 Tecnologías Utilizadas

- **Backend:** Laravel 11.x
- **Base de Datos:** PostgreSQL/SQLite
- **ORM:** Eloquent con relaciones
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Estilos:** CSS Grid, Flexbox, Gradientes modernos
- **Iconos:** Font Awesome 6
- **API:** REST con JSON responses
- **Validación:** Form Requests de Laravel

## 📋 Requisitos del Sistema

- PHP >= 8.2
- Composer
- PostgreSQL o SQLite
- Git
- Navegador web moderno

## ⚡ Instalación Rápida

### 1. Clonar el Repositorio
```bash
git clone https://github.com/geiner28/phones-laravel.git
cd phones-laravel
```

### 2. Instalar Dependencias
```bash
composer install
```

### 3. Configurar Variables de Entorno
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configurar Base de Datos
Editar `.env` con tus credenciales de base de datos:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=phones
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

O usar SQLite (más simple):
```env
DB_CONNECTION=sqlite
DB_DATABASE=/ruta/completa/al/database.sqlite
```

### 5. Ejecutar Migraciones y Seeders
```bash
php artisan migrate --seed
```

### 6. Iniciar Servidor de Desarrollo
```bash
php artisan serve
```

¡Listo! 🎉 Tu aplicación estará disponible en `http://127.0.0.1:8000`

## 🌐 URLs Disponibles

### 🖥️ Interfaces Web
- **Panel de Administración:** `http://127.0.0.1:8000/admin.html`
- **Dashboard Simplificado:** `http://127.0.0.1:8000/dashboard.html`

### 📡 API Endpoints

#### 🏷️ Categorías (NUEVO)
- `GET /api/categories` - Listar todas las categorías
- `POST /api/categories` - Crear categoría
- `GET /api/categories/{id}` - Ver categoría específica
- `PUT /api/categories/{id}` - Actualizar categoría
- `DELETE /api/categories/{id}` - Eliminar categoría
- `GET /api/categories-active` ⭐ - Categorías activas con sus teléfonos

#### 📱 Teléfonos (ACTUALIZADO)
- `GET /api/phones` - Listar teléfonos
- `POST /api/phones` - Crear teléfono (requiere category_id y barcode)
- `GET /api/phones/{id}` - Ver teléfono con información de categoría ⭐
- `PUT /api/phones/{id}` - Actualizar teléfono
- `DELETE /api/phones/{id}` - Eliminar teléfono

#### Endpoints Especializados
- `GET /api/phones-paginated` - Lista con paginación
- `GET /api/phones/brand/{brand}` - Filtrar por marca
- `GET /api/phones/smartphones` - Solo smartphones
- `GET /api/phones/price-range/{min}/{max?}` - Rango de precios

## 📊 Estructura de Datos

### Modelo Category (NUEVO)
```json
{
  "id": 1,
  "name": "Smartphones",
  "description": "Teléfonos inteligentes de última generación",
  "priority": 95,
  "estado": true,
  "created_at": "2025-10-06T12:00:00.000000Z",
  "updated_at": "2025-10-06T12:00:00.000000Z"
}
```

### Modelo Phone (ACTUALIZADO)
```json
{
  "id": 1,
  "category_id": 1,
  "category": {
    "id": 1,
    "name": "Smartphones",
    "description": "Teléfonos inteligentes de última generación",
    "priority": 95,
    "estado": true
  },
  "phone_brand": "Samsung",
  "phone_model": "Galaxy S23",
  "barcode": "SAM2024GS23",
  "phone_price": 899.99,
  "phone_display_size": 6,
  "phone_is_smartphone": true,
  "created_at": "2025-09-30T18:00:00.000000Z",
  "updated_at": "2025-09-30T18:00:00.000000Z"
}
```

### Validaciones de Category
- **name:** Requerido, string, máx. 100 caracteres, único
- **description:** Opcional, string, máx. 1000 caracteres
- **priority:** Opcional, entero, 0-100
- **estado:** Requerido, booleano

### Validaciones de Phone (ACTUALIZADO)
- **category_id:** Requerido, entero, debe existir en tabla categories ⭐
- **phone_brand:** Requerido, string, máx. 100 caracteres, solo letras/espacios/guiones
- **phone_model:** Requerido, string, máx. 150 caracteres
- **barcode:** Requerido, string, máx. 50 caracteres, único, solo mayúsculas/números ⭐
- **phone_price:** Requerido, numérico, mín. 0, máx. 99,999,999.99
- **phone_display_size:** Opcional, entero, mín. 1, máx. 20 pulgadas
- **phone_is_smartphone:** Requerido, booleano

## 🔧 Ejemplos de Uso de la API

### Crear una Categoría
```bash
curl -X POST http://127.0.0.1:8000/api/categories \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Smartphones Premium",
    "description": "Teléfonos de alta gama",
    "priority": 95,
    "estado": true
  }'
```

### Crear un Teléfono (ACTUALIZADO)
```bash
curl -X POST http://127.0.0.1:8000/api/phones \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "category_id": 1,
    "phone_model": "iPhone 15 Pro",
    "phone_price": 1199.99,
    "phone_display_size": 6,
    "phone_is_smartphone": true
  }'
```

### Obtener Lista de Teléfonos
```bash
curl -H "Accept: application/json" http://127.0.0.1:8000/api/phones?limit=10
```

### Buscar por Marca
```bash
curl -H "Accept: application/json" http://127.0.0.1:8000/api/phones/brand/Samsung
```

### Filtrar por Rango de Precios
```bash
curl -H "Accept: application/json" http://127.0.0.1:8000/api/phones/price-range/100/500
```

## 🧪 Datos de Prueba

El proyecto incluye seeders que crean automáticamente:
- 📱 50 teléfonos con datos aleatorios
- 📲 30 smartphones específicos
- ☎️ 10 teléfonos básicos
- 💎 10 teléfonos de gama premium
- 🎯 5 teléfonos específicos para testing

### Marcas Incluidas en los Datos de Prueba
Samsung, Apple, Xiaomi, Huawei, OnePlus, Google, Motorola, Sony, LG, Nokia

## 🛠️ Comandos Útiles

```bash
# Ver todas las rutas disponibles
php artisan route:list

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders
php artisan db:seed

# Resetear base de datos con datos frescos
php artisan migrate:fresh --seed

# Verificar configuración
php artisan config:cache

# Limpiar caché
php artisan cache:clear
```

## 👨‍💻 Autor

**Geiner Martinez**
- GitHub: [@geiner28](https://github.com/geiner28)
- Proyecto: [phones-laravel](https://github.com/geiner28/phones-laravel)

---

<p align="center">
Hecho con ❤️ usando Laravel 11
</p>
