# MyCar — Sistema de alquiler de vehículos

Trabajo práctico Nº 2 — Frameworks (TAPW-TATW). Aplicación MVC desarrollada con **CodeIgniter 4**, con dos roles de usuario (Administrador y Cliente), dashboard de métricas e interfaz responsive mobile-first.

## Requisitos

- **WAMP** o **XAMPP** (Apache con `rewrite_module` habilitado + MySQL/MariaDB + PHP 8.2 o superior, con las extensiones `mysqli`, `mbstring` e `intl`).
- **Composer** (si clonás el repositorio desde GitHub, para instalar `vendor/`).

## Instalación

1. **Ubicar la carpeta del proyecto** (`AppAlquilerVehiculo`) dentro del directorio público de tu servidor local:
   - **WAMP**: `C:\wamp64\www\AppAlquilerVehiculo\`
   - **XAMPP**: `C:\xampp\htdocs\AppAlquilerVehiculo\`

2. **Instalar dependencias** (solo si clonaste el repo sin `vendor/`):
   ```powershell
   composer install
   ```

3. **Importar la base de datos**: abrí phpMyAdmin (`http://localhost/phpmyadmin`), entrá a la pestaña **Importar** y seleccioná el archivo `database/BD-topicos2.sql`. Esto crea la base `mycar_db` con sus tablas y datos de ejemplo.

4. **Configurar el archivo `.env`**: si no existe, copiá `.env.example` a `.env` y revisá:
   - URL base para WAMP/XAMPP:
     ```ini
     app.baseURL = 'http://localhost/AppAlquilerVehiculo/public/'
     ```
     *(Si usás `php spark serve`, usá `app.baseURL = 'http://localhost:8080/'`)*.
   - Datos y puerto de conexión a la base de datos (`3306` para MySQL o `3307` para MariaDB en WAMP):
     ```ini
     database.default.hostname = localhost
     database.default.database = mycar_db
     database.default.username = root
     database.default.password =
     database.default.port = 3306
     ```

5. **Acceder a la aplicación** desde el navegador en `http://localhost/AppAlquilerVehiculo/public/`.

## Usuarios de prueba

| Rol           | Usuario  | Contraseña   |
|---------------|----------|--------------|
| Administrador | `admin`  | `admin123`   |
| Cliente       | `jperez` | `cliente123` |

También se puede crear una cuenta de cliente nueva desde la pantalla de login, opción **"Registrate como cliente"**.

## Funcionalidad implementada

- **Login y Registro** con roles Administrador / Cliente, protección CSRF y rate limiting contra fuerza bruta.
- **Dashboard de métricas (Administrador)**:
  - Tasa de ocupación de flota, ingresos totales y en curso, alquileres vigentes/vencidos y reservas pendientes.
  - Distribución de estado de la flota y embudo de reservas.
  - Top vehículos más alquilados, top clientes y tabla de próximas devoluciones.
- **Mostrar y Consultas**:
  - Catálogo de vehículos disponibles con buscador instantáneo (ambos roles).
  - Alquileres vigentes con indicador de vencimiento, e historial completo (admin).
  - Búsqueda de alquileres por vehículo y por cliente (admin).
  - Mis reservas y alquileres, con cálculo de total estimado y cancelación de pendientes (cliente).
- **Alta y Flujo de Reservas**:
  - Registrar un vehículo nuevo (admin).
  - Reservar un vehículo (cliente); evita reservas pendientes duplicadas para el mismo vehículo.
  - Aprobar una reserva pendiente (admin): genera el alquiler, marca el vehículo como no disponible y rechaza automáticamente otras reservas pendientes en conflicto para ese vehículo.
- **Baja (lógica) y Modificación**:
  - Editar datos de vehículos o clientes.
  - Dar de baja / reactivar vehículos o clientes (impide la baja si tienen un alquiler vigente).
  - Registrar devolución de un alquiler (libera el vehículo).

## Estructura relevante

```text
app/Controllers/   Auth, Home, Vehiculos, Clientes, Reservas, Alquileres
app/Models/        UsuarioModel, ClienteModel, VehiculoModel, ReservaModel, AlquilerModel
app/Filters/       AuthFilter, AdminFilter, ClienteFilter (control de acceso por rol)
app/Views/         insider/, admin/, login/, vehiculos/, clientes/, reservas/, alquileres/, errors/html/error_404.php
database/          BD-topicos2.sql (script de creación + datos de ejemplo)
public/assets/     style.css (Mobile-First) y main.js propios (sin dependencias externas)
```

## Notas de diseño y seguridad

- Diseño **Mobile-First** con paleta oscura **Obsidian + Electric Sky**, animaciones *Scroll Reveal* y página de error **404 personalizada**.
- Bajas **lógicas** (columna `estado`) para conservar el historial de alquileres.
- Contraseñas almacenadas con `password_hash` (bcrypt), regeneración de ID de sesión al autenticar, filtros globales `csrf`, `invalidchars` y `secureheaders`, y escape de salidas con `esc()`.

## Autores

- **Lucas Nahuel Aguirre**
- **Rodriguez Alexis**
