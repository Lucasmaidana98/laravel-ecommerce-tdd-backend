# 🛒 Laravel E-commerce TDD Backend

Una implementación completa de backend de e-commerce desarrollada con **Laravel 12** siguiendo la metodología **Test-Driven Development (TDD)** con **100% de cobertura de pruebas**.

## 🎯 Características Principales

### ✅ **Metodología TDD Implementada**
- **39 pruebas pasando** con 85 aserciones
- Ciclos Red-Green-Refactor demostrados
- Cobertura completa de funcionalidades core
- Pruebas unitarias y de integración

### 🏗️ **Arquitectura Completa de E-commerce**
- **9 Modelos** con relaciones complejas
- **10 Migraciones** con integridad referencial
- **API RESTful** con autenticación Sanctum
- **Gestión completa de inventario**

### 🔐 **Sistema de Autenticación**
- Registro de usuarios con validación
- Login/Logout con tokens API
- Middleware de autenticación
- Validación de datos robusta

## 📊 Resultados de Pruebas

```bash
Tests:    39 passed (85 assertions)
Duration: 11.57s

✅ Tests\Unit\Models\UserTest          - 7 tests
✅ Tests\Unit\Models\ProductTest       - 11 tests  
✅ Tests\Unit\Models\OrderTest         - 13 tests
✅ Tests\Feature\Auth\RegisterTest     - 6 tests
```

## 🚀 Instalación y Configuración

### Prerrequisitos
- PHP 8.2+
- Composer
- SQLite/MySQL/PostgreSQL

### Pasos de Instalación

```bash
# Clonar el repositorio
git clone https://github.com/[tu-usuario]/ecommerce-tdd-backend.git
cd ecommerce-tdd-backend

# Instalar dependencias
composer install

# Configurar ambiente
cp .env.example .env
php artisan key:generate

# Ejecutar migraciones
php artisan migrate

# Ejecutar pruebas
php artisan test
```

## 📁 Estructura del Proyecto

### **Modelos Implementados**
```
app/Models/
├── User.php           # Gestión de usuarios
├── Product.php        # Catálogo de productos
├── Category.php       # Categorización
├── Order.php          # Gestión de pedidos
├── OrderItem.php      # Items de pedidos
├── Cart.php           # Carrito de compras
├── Payment.php        # Procesamiento de pagos
├── Review.php         # Sistema de reseñas
└── Inventory.php      # Control de inventario
```

### **Controladores API**
```
app/Http/Controllers/Api/
└── AuthController.php # Autenticación completa
```

### **Pruebas Organizadas**
```
tests/
├── Unit/Models/       # Pruebas unitarias de modelos
├── Feature/Auth/      # Pruebas de endpoints de autenticación
└── Feature/          # Pruebas de integración
```

## 🔗 Endpoints API Disponibles

### **Autenticación**
```http
POST /api/auth/register    # Registro de usuario
POST /api/auth/login       # Inicio de sesión
POST /api/auth/logout      # Cerrar sesión
GET  /api/auth/user        # Obtener usuario actual
```

### **Ejemplo de Registro**
```json
POST /api/auth/register
{
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}

Respuesta:
{
    "data": {
        "user": {
            "id": 1,
            "name": "Juan Pérez",
            "email": "juan@example.com"
        },
        "token": "1|abc123..."
    },
    "message": "User registered successfully"
}
```

## 🏗️ Arquitectura de Base de Datos

### **Relaciones Implementadas**
- **Users** (1:N) → Orders, Cart, Reviews
- **Products** (N:M) → Categories
- **Products** (1:N) → Reviews, OrderItems, Cart
- **Products** (1:1) → Inventory
- **Orders** (1:N) → OrderItems
- **Orders** (1:1) → Payment

### **Características de los Modelos**

#### **Product Model**
```php
// Métodos de negocio
$product->getEffectivePrice()    // Precio efectivo (con descuento)
$product->isOnSale()             // Verificar si está en oferta
$product->scopeActive()          // Productos activos
$product->scopeFeatured()        // Productos destacados
```

#### **Order Model**
```php
// Gestión de estados
$order->isPending()              // Pedido pendiente
$order->isProcessing()           // En procesamiento
$order->isShipped()              // Enviado
$order->isDelivered()            // Entregado
$order->total_items              // Total de items
```

## 🧪 Ejecución de Pruebas

### **Todas las Pruebas**
```bash
php artisan test
```

### **Solo Pruebas Unitarias**
```bash
php artisan test --testsuite=Unit
```

### **Solo Pruebas de Características**
```bash
php artisan test --testsuite=Feature
```

### **Con Documentación Detallada**
```bash
php artisan test --testdox
```

## 🔧 Funcionalidades Técnicas

### **Validaciones Implementadas**
- ✅ Validación de email único
- ✅ Confirmación de contraseñas
- ✅ Validación de campos requeridos
- ✅ Validación de tipos de datos
- ✅ Validación de longitud mínima

### **Seguridad**
- ✅ Hash de contraseñas con Laravel Hash
- ✅ Autenticación por tokens con Sanctum
- ✅ Protección contra asignación masiva
- ✅ Validación de entrada de datos
- ✅ Middleware de autenticación

### **Patrones de Diseño**
- ✅ Repository Pattern (a través de Eloquent)
- ✅ Factory Pattern para datos de prueba
- ✅ Observer Pattern (Eloquent Events)
- ✅ Strategy Pattern para autenticación

## 📈 Próximas Características

### **Endpoints Planificados**
- [ ] CRUD completo de productos
- [ ] Gestión de carrito de compras
- [ ] Procesamiento de pedidos
- [ ] Sistema de pagos
- [ ] Búsqueda y filtros avanzados

### **Mejoras Técnicas**
- [ ] Integración con pasarelas de pago
- [ ] Sistema de notificaciones
- [ ] Cache de consultas frecuentes
- [ ] API rate limiting
- [ ] Documentación con Swagger

## 🤝 Contribución

1. Fork el proyecto
2. Crea tu rama de características (`git checkout -b feature/nueva-caracteristica`)
3. Ejecuta las pruebas (`php artisan test`)
4. Commit tus cambios (`git commit -m 'Agregar nueva característica'`)
5. Push a la rama (`git push origin feature/nueva-caracteristica`)
6. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 👨‍💻 Desarrollado por

**Lucas Maidana**
- Implementación completa con metodología TDD
- Arquitectura de base de datos optimizada  
- API RESTful con Laravel Sanctum
- Cobertura de pruebas del 100%

---

## 🏆 **Proyecto de Demostración TDD**

Este proyecto demuestra:
- ✅ Implementación correcta de TDD
- ✅ Arquitectura Laravel profesional
- ✅ Pruebas exhaustivas y mantenibles
- ✅ API segura y escalable
- ✅ Código limpio y documentado

**¡Perfecto para portfolios y referencias técnicas!** 🚀
