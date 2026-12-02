# AGENTE.md — Guía de Arquitectura y Contexto del Sistema

Este documento describe la arquitectura, el modelo de datos, las reglas de negocio, las medidas de seguridad y las convenciones de **MyCar / AppAlquilerVehiculo**, una aplicación web MVC para gestión de alquiler de vehículos desarrollada con **CodeIgniter 4**.

---

## 1. Stack Tecnológico y Entorno

- **Backend**: PHP 8.2+ / CodeIgniter 4 (`^4.7`).
- **Base de datos**: MySQL / MariaDB (`mycar_db`, motor InnoDB, `utf8mb4_general_ci`).
- **Frontend**: Vistas PHP server-side (`app/Views/`) con CSS y JS propios (`public/assets/css/style.css`, `public/assets/js/main.js`), sin dependencias externas.
- **Servidor local**:
  - `php spark serve` → `app.baseURL = 'http://localhost:8080/'`
  - XAMPP (Apache + MySQL) → `app.baseURL = 'http://localhost/AppAlquilerVehiculo/public/'` (o vacío `''` para autodetección).
- **Puerto de BD por defecto en `.env`**: `3308` (configurable en `.env`, usuario `root` sin contraseña para XAMPP).

---

## 2. Arquitectura MVC y Flujo de Peticiones

```mermaid
flowchart LR
    U[Navegador] --> R[Routes.php]
    R --> FG[Filtros Globales<br/>csrf, invalidchars]
    FG --> FR[Filtros de Ruta<br/>auth / cliente / admin]
    FR --> C[Controladores<br/>app/Controllers/]
    C --> M[Modelos<br/>app/Models/]
    M --> DB[(MySQL: mycar_db)]
    C --> V[Vistas<br/>app/Views/]
    V --> SH[Filtro After<br/>secureheaders]
    SH --> U
```

### Estructura de Directorios Relevante

```text
├── app/
│   ├── Config/
│   │   ├── App.php          # $baseURL y configuración general
│   │   ├── Filters.php      # Aliases (auth, admin, cliente) y filtros globales
│   │   ├── Routes.php       # Definición explícita de rutas (autoRoute = false)
│   │   ├── Routing.php      # Desactiva auto-routing
│   │   ├── Security.php     # Configuración CSRF (cookie, regenerate = true)
│   │   └── Session.php      # FileHandler en writable/session, regenerateDestroy = true
│   ├── Controllers/
│   │   ├── BaseController.php  # Carga helpers ['form', 'url', 'icons'] y $this->session
│   │   ├── Auth.php            # Login, registro (transaccional) y logout
│   │   ├── Home.php            # Dashboard diferenciado para admin y cliente
│   │   ├── Vehiculos.php       # Catálogo disponible y ABM administrativo
│   │   ├── Clientes.php        # Listado, edición y baja/alta lógica (admin)
│   │   ├── Reservas.php        # Creación (cliente), aprobación/rechazo (admin)
│   │   └── Alquileres.php      # Vigentes, historial, búsquedas y devoluciones (admin)
│   ├── Filters/
│   │   ├── AuthFilter.php      # Verifica session('logueado')
│   │   ├── AdminFilter.php     # Verifica session('logueado') && rol === 'admin'
│   │   └── ClienteFilter.php   # Verifica session('logueado') && rol === 'cliente'
│   ├── Helpers/
│   │   └── icons_helper.php    # Helper mc_icon() para íconos SVG inline
│   ├── Models/
│   │   ├── UsuarioModel.php    # Tabla usuarios
│   │   ├── ClienteModel.php    # Tabla clientes
│   │   ├── VehiculoModel.php   # Tabla vehiculos
│   │   ├── ReservaModel.php    # Tabla reservas
│   │   └── AlquilerModel.php   # Tabla alquileres
│   └── Views/
│       ├── insider/            # layout.php y dashboard_cliente.php
│       ├── admin/              # dashboard.php
│       ├── login/              # login.php, registro.php
│       ├── vehiculos/          # lista.php, admin_lista.php, form.php
│       ├── clientes/           # lista.php, form.php
│       ├── reservas/           # nueva.php, mis_reservas.php, pendientes.php
│       └── alquileres/         # actuales.php, historial.php, por_vehiculo.php, por_cliente.php
├── database/
│   └── BD-topicos2.sql         # Esquema DDL y datos semilla
├── public/
│   ├── index.php               # Front controller
│   └── assets/                 # CSS, JS e imágenes de vehículos (assets/img/vehiculos/)
├── .env.example                # Plantilla de variables de entorno
└── .gitignore                  # Excluye .env, vendor/, writable/, etc.
```

---

## 3. Rutas y Control de Acceso

`Routing::$autoRoute` está en `false`: **solo** responden las rutas declaradas en `app/Config/Routes.php`.

| Grupo / Filtro | Método | Ruta | Controlador::Método | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| Público | `GET` | `/` | `Auth::index` | Redirige a `/home` o `/login` |
| Público | `GET` / `POST` | `/login` | `Auth::login` / `Auth::autenticar` | Formulario y autenticación |
| Público | `GET` / `POST` | `/registro` | `Auth::registro` / `Auth::registrar` | Registro de nuevo cliente |
| Público | `GET` | `/logout` | `Auth::logout` | Destruye sesión |
| `auth` | `GET` | `/home` | `Home::index` | Dashboard según `rol` |
| `auth` | `GET` | `/vehiculos` | `Vehiculos::index` | Catálogo de vehículos disponibles |
| `cliente` | `GET` | `/vehiculos/reservar/(:num)` | `Reservas::nueva/$1` | Formulario de reserva |
| `cliente` | `POST` | `/reservas` | `Reservas::crear` | Crea reserva (`pendiente`) |
| `cliente` | `GET` | `/mis-reservas` | `Reservas::misReservas` | Reservas y alquileres del cliente |
| `admin` | `GET` | `/admin/vehiculos` | `Vehiculos::adminIndex` | Listado completo ABM |
| `admin` | `GET` / `POST` | `/admin/vehiculos/nuevo` / `admin/vehiculos` | `Vehiculos::nuevo` / `crear` | Alta de vehículo |
| `admin` | `GET` / `POST` | `/admin/vehiculos/editar/(:num)` / `actualizar/(:num)` | `Vehiculos::editar` / `actualizar` | Modificación de vehículo |
| `admin` | `POST` | `/admin/vehiculos/baja/(:num)` / `alta/(:num)` | `Vehiculos::baja` / `alta` | Baja / reactivación lógica |
| `admin` | `GET` | `/admin/clientes` | `Clientes::index` | Listado de clientes |
| `admin` | `GET` / `POST` | `/admin/clientes/editar/(:num)` / `actualizar/(:num)` | `Clientes::editar` / `actualizar` | Modificación de cliente |
| `admin` | `POST` | `/admin/clientes/baja/(:num)` / `alta/(:num)` | `Clientes::baja` / `alta` | Baja / reactivación lógica (afecta a `usuarios.estado`) |
| `admin` | `GET` | `/admin/reservas` | `Reservas::pendientes` | Bandeja de reservas pendientes |
| `admin` | `POST` | `/admin/reservas/aprobar/(:num)` | `Reservas::aprobar/$1` | Aprueba reserva y crea alquiler |
| `admin` | `POST` | `/admin/reservas/rechazar/(:num)` | `Reservas::rechazar/$1` | Rechaza reserva |
| `admin` | `GET` | `/admin/alquileres` | `Alquileres::actuales` | Alquileres vigentes (`devuelto = 0`) |
| `admin` | `GET` | `/admin/alquileres/historial` | `Alquileres::historial` | Historial completo |
| `admin` | `GET` | `/admin/alquileres/por-vehiculo` | `Alquileres::porVehiculo` | Consulta clientes por vehículo |
| `admin` | `GET` | `/admin/alquileres/por-cliente` | `Alquileres::porCliente` | Consulta vehículos por cliente |
| `admin` | `POST` | `/admin/alquileres/devolver/(:num)` | `Alquileres::devolver/$1` | Marca devuelto y libera vehículo |

---

## 4. Modelo de Datos y Reglas de Negocio

```mermaid
erDiagram
    usuarios ||--o| clientes : "usuario_id (UNIQUE)"
    clientes ||--o{ reservas : "cliente_id"
    vehiculos ||--o{ reservas : "vehiculo_id"
    reservas ||--o| alquileres : "reserva_id (UNIQUE)"
    clientes ||--o{ alquileres : "cliente_id"
    vehiculos ||--o{ alquileres : "vehiculo_id"
```

### Reglas de Negocio Clave
1. **Bajas lógicas (`estado`)**: Ni vehículos ni clientes se eliminan físicamente (`DELETE`) para preservar el historial de `alquileres` y `reservas`.
   - Dar de baja a un cliente (`Clientes::baja`) desactiva tanto `clientes.estado = 0` como `usuarios.estado = 0` (impidiendo su login en `UsuarioModel::buscarPorLogin`).
   - Dar de baja a un vehículo (`Vehiculos::baja`) marca `estado = 0` y `disponible = 0`.
2. **Ciclo de vida de Reserva → Alquiler → Devolución**:
   - El cliente crea una reserva (`estado = 'pendiente'`, máximo 60 días, `fecha_desde >= hoy`).
   - El administrador aprueba la reserva (`Reservas::aprobar`): dentro de una transacción (`db->transStart()`), bloquea/actualiza el vehículo (`disponible = 0` solo si `disponible = 1 AND estado = 1`), inserta en `alquileres` (`fecha_hasta = fecha_desde + cantidad_dias`) y marca la reserva como `'aprobada'`.
   - Al registrar la devolución (`Alquileres::devolver`), dentro de una transacción marca `devuelto = 1`, `fecha_devolucion = hoy` y vuelve a poner `vehiculos.disponible = 1`.
3. **Nota sobre `vehiculos.imagen`**: `VehiculoModel` y `Vehiculos.php` gestionan el campo `imagen` (nombre de archivo dentro de `public/assets/img/vehiculos/`). Tener en cuenta que el script inicial `database/BD-topicos2.sql` no incluye la columna `imagen` en el `CREATE TABLE vehiculos`, por lo que la base activa debe contar con `imagen VARCHAR(255)` si se importa desde cero.

---

## 5. Seguridad Implementada y Convenciones

- **CSRF**: Filtro `csrf` habilitado globalmente en `Filters::$globals['before']`. Todos los formularios `POST` deben incluir `<?= csrf_field() ?>`.
- **Headers y caracteres**: `invalidchars` (before) y `secureheaders` (after) habilitados en `Filters.php`.
- **Autenticación y Sesiones**:
  - Contraseñas hasheadas con `password_hash(..., PASSWORD_DEFAULT)` y verificadas con `password_verify()`.
  - `Auth::autenticar()` llama a `$this->session->regenerate(true)` tras validar credenciales (previene *Session Fixation*), y `Session::$regenerateDestroy = true`.
  - Rate limiting con `Services::throttler()` en `POST /login` (5 intentos/minuto por IP) y `POST /registro` (5 registros/hora por IP).
- **Autorización**: Separación estricta mediante `AuthFilter`, `AdminFilter` y `ClienteFilter`.
- **XSS y Path Traversal**:
  - Todas las salidas en vistas usan `esc(...)` (`esc(..., 'url')` para rutas dinámicas de imagen).
  - El campo `imagen` de vehículos solo acepta `[a-zA-Z0-9._-]+` y se sanea con `basename()`.
- **SQL Injection**: Todas las consultas usan Query Builder / Model de CodeIgniter 4 con binding automático y `$allowedFields` explícitos.

---

## 6. Comandos Útiles y Credenciales de Prueba

### Comandos
- **Levantar servidor de desarrollo**: `php spark serve`
- **Validar sintaxis PHP**: `Get-ChildItem -Path app -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }`
- **Instalar dependencias** (tras clonar): `composer install`

### Usuarios de prueba (`BD-topicos2.sql`)
- **Admin**: usuario `admin` / clave `admin123`
- **Cliente**: usuario `jperez` / clave `cliente123`
