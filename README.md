# CARPINTERÍA — Sistema Web de Muebles Personalizados

Plataforma web integral desarrollada para la materia **Programación Web Avanzado**, construida con **Laravel 13**, **PHP 8.4**, **Vue 3**, **Vite**, **Bootstrap 5** y **MariaDB** dentro de un mismo proyecto integrado.

## Tecnologías utilizadas

- **Frontend:** Vue 3, Vue Router, Pinia, Vite, HTML5, CSS3, JavaScript, Bootstrap 5, Bootstrap Icons, Fetch API (JSON), DataTables (`datatables.net-bs5`), SweetAlert2, Chart.js.
- **Backend:** PHP 8.4, Laravel 13 (Arquitectura MVC + Eloquent ORM + Servicios + Middlewares de seguridad), DomPDF (`barryvdh/laravel-dompdf`), PhpSpreadsheet (`phpoffice/phpspreadsheet`).
- **Base de datos:** MariaDB 10.4+ (`CARPINTERIA`, puerto `3307`, 20 tablas de negocio).

## Requisitos e instalación local (XAMPP)

1. Iniciar **MySQL/MariaDB** en XAMPP (puerto `3307`).
2. Verificar que exista la base de datos `CARPINTERIA` con las 20 tablas (en un equipo nuevo, importar [database/sql/carpinteria_schema.sql](database/sql/carpinteria_schema.sql)).
3. Confirmar la configuración en `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3307
   DB_DATABASE=CARPINTERIA
   DB_USERNAME=root
   DB_PASSWORD=

   AUTH_MODEL=App\Models\Usuario
   SESSION_DRIVER=file
   SESSION_LIFETIME=30
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```
4. Instalar dependencias (si se clona en otro equipo):
   ```bash
   composer install
   npm install
   ```
5. Poblar datos iniciales no destructivos (cuentas demo + 8 muebles base del catálogo):
   ```bash
   php artisan db:seed --class=CarpinteriaInitialSeeder
   ```
   *(No usar `migrate:fresh` ni `db:wipe` para conservar íntegra la base de datos `CARPINTERIA`.)*
6. Ejecutar la aplicación localmente:
   - Terminal 1 (servidor Laravel):
     ```bash
     php artisan serve --port=8001
     ```
   - Terminal 2 (Vite en desarrollo, o compilar una sola vez con `npm run build`):
     ```bash
     npm run dev
     ```
7. Abrir en el navegador: `http://127.0.0.1:8001`

## Credenciales iniciales de demostración

| Rol | Correo | Contraseña |
| --- | --- | --- |
| **Administrador** | `admin@carpinteria.com` | `Admin1234` |
| **Cliente** | `cliente@carpinteria.com` | `Cliente1234` |

*(También puedes registrar nuevos clientes desde `/registro`.)*

## Cumplimiento de las 4 Unidades

- **Unidad 1 (Framework del lado del cliente):** Vue 3 con componentes reutilizables (`Navbar`, `MuebleCard`, `DataTableWrapper`, `EstadoStepper`, `PersonalizacionResumen` y 8 formularios independientes de personalización), Pinia, Vue Router con guardias por rol y validaciones reactivas.
- **Unidad 2 (AJAX):** Consumo real vía **Fetch API** + JSON con CSRF en `resources/js/services/api.js` y `carpinteriaService.js`, notificaciones SweetAlert2 y actualización dinámica sin recargar la página.
- **Unidad 3 (MVC):** 20 modelos Eloquent (`app/Models/`), servicios de negocio (`CotizacionService`, `PersonalizacionService`), controladores API (`app/Http/Controllers/Api/`) y vistas Blade/Vue.
- **Unidad 4 (Framework backend):** Laravel 13 con rutas REST JSON (`routes/api.php`), autenticación personalizada sobre `usuario`, autorización por roles (`EnsureUserRole`), expiración por inactividad de 30 minutos (`CheckSessionInactivity`), bloqueo tras 5 intentos fallidos por 5 minutos, CRUD completos y exportación real a PDF y Excel.

## Documentación adicional

- **Documentación técnica, Diagrama ER, API y Manual de Usuario:** [docs/DOCUMENTACION_TECNICA_Y_MANUAL.md](docs/DOCUMENTACION_TECNICA_Y_MANUAL.md)
- **Script SQL de la base de datos:** [database/sql/carpinteria_schema.sql](database/sql/carpinteria_schema.sql)

## Pruebas automatizadas

Ejecutar la suite de pruebas (usa transacciones con rollback automático, sin modificar ni borrar datos reales):

```bash
php artisan test --filter=CarpinteriaApiTest
```
