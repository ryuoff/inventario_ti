# Inventario TI — Sistema Web
## Stack: PHP (sin framework) + MySQL + HTML/CSS/JS

---

## Estructura del Proyecto

```
inventario_ti/
├── public/                    ← Raíz web (apuntar Apache/Nginx aquí)
│   ├── index.php              ← Front controller (único punto de entrada)
│   ├── .htaccess              ← URL rewriting
│   ├── css/
│   │   └── app.css            ← Estilos globales (dark theme)
│   └── js/
│       └── app.js             ← JavaScript principal
│
├── src/
│   ├── config/
│   │   ├── app.php            ← Config general, sesiones, autoload, roles
│   │   └── database.php       ← Conexión PDO (singleton)
│   │
│   ├── controllers/
│   │   ├── AuthController.php         ← Login / Logout
│   │   ├── DashboardController.php    ← KPIs y alertas
│   │   ├── EquiposController.php      ← CRUD equipos + export CSV
│   │   ├── TicketsController.php      ← Tickets + comentarios + cambio estatus
│   │   ├── ReportesController.php     ← Reportes + export CSV
│   │   ├── LicenciasController.php    ← (implementar)
│   │   ├── MantenimientoController.php← (implementar)
│   │   ├── MovilesController.php      ← (implementar)
│   │   ├── ConsumiblesController.php  ← (implementar)
│   │   ├── RedController.php          ← (implementar)
│   │   ├── BackupsController.php      ← (implementar)
│   │   ├── CuentasController.php      ← (implementar)
│   │   ├── PrestamosController.php    ← (implementar)
│   │   ├── RacksController.php        ← (implementar)
│   │   ├── AuditoriaController.php    ← (implementar)
│   │   └── CatalogosController.php    ← (implementar)
│   │
│   ├── models/
│   │   ├── BaseModel.php      ← CRUD genérico (all, find, insert, update, delete, paginate)
│   │   └── EquipoModel.php    ← Queries específicas de equipos
│   │
│   ├── helpers/
│   │   ├── Auth.php           ← Sesión, roles, flash messages
│   │   └── Response.php       ← JSON responses y redirects
│   │
│   └── views/
│       ├── layouts/
│       │   └── main.php       ← Layout principal (sidebar + topbar)
│       ├── auth/
│       │   └── login.php
│       ├── dashboard/
│       │   └── index.php
│       ├── equipos/
│       │   ├── index.php      ← Lista + filtros + paginación
│       │   ├── show.php       ← Detalle + timeline + tickets + mantenimientos
│       │   └── form.php       ← Formulario crear/editar
│       ├── tickets/
│       │   ├── index.php      ← (implementar)
│       │   ├── show.php       ← (implementar)
│       │   └── form.php       ← (implementar)
│       └── reportes/
│           ├── index.php      ← Menú de reportes
│           └── tabla.php      ← Vista genérica de tabla + búsqueda + export
│
└── database/
    └── usuarios.sql           ← Tabla de usuarios del sistema

```

---

## Instalación paso a paso

### 1. Base de datos
```sql
-- Ejecutar en orden:
mysql -u root -p < inventario_ti_completo.sql
mysql -u root -p inventario_ti < historiales_auditoria_ti.sql
mysql -u root -p inventario_ti < database/usuarios.sql
```

### 2. Servidor web
Copiar la carpeta `inventario_ti/` a tu directorio web:
- **XAMPP / WAMP**: `C:/xampp/htdocs/inventario_ti/`
- **Linux Apache**: `/var/www/html/inventario_ti/`

Asegurarse de que `mod_rewrite` esté habilitado.

### 3. Configuración
Editar `src/config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'inventario_ti');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_password');
```

Editar `src/config/app.php`:
```php
define('BASE_URL', 'http://localhost/inventario_ti/public');
```

### 4. Acceder al sistema
```
http://localhost/inventario_ti/public
```

**Usuarios de prueba:**
| Usuario  | Contraseña   | Rol      |
|----------|-------------|----------|
| admin    | password    | Admin    |
| carlos   | password    | Técnico  |
| ana      | consulta    | Consulta |

> ⚠️ Cambiar contraseñas en producción con `password_hash('NuevaPass', PASSWORD_BCRYPT, ['cost'=>12])`

---

## Flujo de una petición

```
Browser → public/index.php
            ↓
        Lee ?page=equipos&action=index
            ↓
        Verifica Auth::check() y Auth::hasRole()
            ↓
        new EquiposController()->index()
            ↓
        EquipoModel::getAllCompleto()  ← PDO → MySQL
            ↓
        require views/equipos/index.php
            ↓
        ob_start() → $content → require layouts/main.php
            ↓
        HTML al browser
```

---

## Roles y permisos

| Módulo           | Admin | Técnico | Consulta |
|-----------------|:-----:|:-------:|:--------:|
| Dashboard        | ✅    | ✅      | ✅       |
| Equipos (ver)    | ✅    | ✅      | ✅       |
| Equipos (editar) | ✅    | ✅      | ❌       |
| Equipos (borrar) | ✅    | ❌      | ❌       |
| Tickets          | ✅    | ✅      | ✅       |
| Licencias        | ✅    | ✅      | ✅       |
| Consumibles      | ✅    | ✅      | ❌       |
| Cuentas/Accesos  | ✅    | ❌      | ❌       |
| Auditoría        | ✅    | ❌      | ❌       |
| Reportes         | ✅    | ✅      | ✅       |
| Catálogos        | ✅    | ❌      | ❌       |

---

## Patrón para implementar nuevos módulos

Tomando `LicenciasController` como ejemplo:

```php
// src/controllers/LicenciasController.php
class LicenciasController {
    public function index()  { /* lista + filtros */ }
    public function show()   { /* detalle */ }
    public function create() { /* formulario */ }
    public function store()  { /* POST crear */ }
    public function edit()   { /* formulario edición */ }
    public function update() { /* POST actualizar */ }
    public function delete() { /* eliminar */ }
}
```

Crear modelo extendiendo `BaseModel`:
```php
class LicenciaModel extends BaseModel {
    protected string $table = 'licencias';
    protected string $primaryKey = 'id_licencia';
    // métodos específicos...
}
```

Agregar la ruta en `public/index.php` (ya incluida).

---

## Requisitos del servidor
- PHP 8.1+
- MySQL 8.0+ / MariaDB 10.6+
- Apache con `mod_rewrite` habilitado
- Extensión PDO + pdo_mysql habilitada
