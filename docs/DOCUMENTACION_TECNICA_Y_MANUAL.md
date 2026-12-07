# Documentación Técnica y Manual de Usuario — Sistema Web CARPINTERÍA

## 1. Arquitectura MVC + SPA Integrada

El proyecto integra **Laravel 13** (backend MVC + API JSON) y **Vue 3** (frontend SPA servido desde `resources/views/app.blade.php` y compilado con Vite) en una sola aplicación:

- **Modelos (`app/Models/`):** 20 modelos Eloquent en español y singular mapeados exactamente a las 20 tablas de MariaDB (`Usuario`, `Cliente`, `CategoriaMueble`, `Mueble`, `Madera`, `Acabado`, `Diseno`, `Cotizacion`, `EstadoPedido`, `Pedido`, `BitacoraEstadoPedido`, `Pago` y los 8 modelos `Personalizacion*`).
- **Servicios de dominio (`app/Services/`):**
  - `PersonalizacionService`: validación y persistencia exclusiva en las 8 tablas de personalización.
  - `CotizacionService`: cálculo oficial en el servidor de volumen en m³ y precio estimado.
- **Middlewares (`app/Http/Middleware/`):**
  - `EnsureUserRole`: protección de endpoints por rol (`admin` / `cliente`).
  - `CheckSessionInactivity`: cierre automático de sesión tras 30 minutos (1800 segundos) de inactividad.
- **Controladores (`app/Http/Controllers/Api/`):**
  - Públicos y cliente: `AuthController`, `CatalogoController`, `CotizacionController`, `DisenoController`, `PedidoController`.
  - Administración: `AdminDashboardController`, `AdminCategoriaController`, `AdminMuebleController`, `AdminMaderaController`, `AdminAcabadoController`, `AdminClienteController`, `AdminCotizacionController`, `AdminPedidoController`, `AdminPagoController`, `AdminReporteController`.
- **Frontend (`resources/js/`):**
  - `services/`: cliente Fetch API con manejo de CSRF y errores (`api.js`, `carpinteriaService.js`).
  - `stores/`: estado global con Pinia (`authStore.js`, `catalogoStore.js`).
  - `router/`: navegación SPA con guardias por autenticación y rol (`index.js`).
  - `components/`: componentes reutilizables + 8 formularios independientes en `components/personalizacion/`.
  - `views/`: vistas públicas, panel del cliente y panel administrativo.

---

## 2. Diagrama Entidad-Relación (20 tablas)

```mermaid
erDiagram
    usuario ||--o| cliente : "1:1"
    categoria_mueble ||--o{ mueble : "1:N"
    cliente ||--o{ diseno : "1:N"
    mueble |o--o{ diseno : "1:N opcional"
    madera ||--o{ diseno : "1:N"
    acabado ||--o{ diseno : "1:N"
    diseno ||--o{ cotizacion : "1:N"
    cotizacion ||--o| pedido : "1:1"
    cliente ||--o{ pedido : "1:N"
    estado_pedido ||--o{ pedido : "1:N"
    pedido ||--o{ bitacora_estado_pedido : "1:N"
    estado_pedido ||--o{ bitacora_estado_pedido : "1:N"
    pedido ||--o{ pago : "1:N"
    diseno ||--o| personalizacion_mesa : "1:1"
    diseno ||--o| personalizacion_silla : "1:1"
    diseno ||--o| personalizacion_ropero : "1:1"
    diseno ||--o| personalizacion_escritorio : "1:1"
    diseno ||--o| personalizacion_librero : "1:1"
    diseno ||--o| personalizacion_closet : "1:1"
    diseno ||--o| personalizacion_comedor : "1:1"
    diseno ||--o| personalizacion_mueble_tv : "1:1"
```

---

## 3. Criterio de Cálculo de Cotizaciones (Backend)

El cálculo se realiza siempre en el servidor (`App\Services\CotizacionService`):

$$\text{Volumen (m}^3) = \frac{d_1 \times d_2 \times d_3}{1{,}000{,}000}$$

$$\text{Precio estimado} = \text{Precio base del mueble} + (\text{Volumen} \times \text{costo\_m3}) + \text{costo\_adicional del acabado}$$

Dimensiones empleadas (capturadas en cm, rango validado `10` a `400` cm):
- **Mesas y Escritorios:** `largo × ancho × alto`
- **Roperos, Libreros, Closets y Muebles para TV:** `alto × ancho × profundidad`
- **Sillas:** `alto_asiento × ancho × profundidad`
- **Comedores:** `largo_mesa × ancho_mesa × 75` (altura estándar de mesa de comedor: `75 cm`, ya que `personalizacion_comedor` registra `largo_mesa` y `ancho_mesa`).

El resultado se redondea a 2 decimales y se presenta como **cotización estimada** hasta que el administrador confirme el `precio_final`.

---

## 4. Endpoints REST / JSON

| Módulo | Método y Ruta | Acceso |
| --- | --- | --- |
| Auth | `POST /api/usuarios/registrar`, `POST /api/auth/login` | Público |
| Auth | `POST /api/auth/logout`, `GET /api/auth/usuario` | Autenticado |
| Catálogo | `GET /api/categorias`, `/api/muebles`, `/api/maderas`, `/api/acabados` | Público |
| Cotización | `POST /api/cotizaciones/estimar` | Público |
| Diseños | `GET/POST /api/disenos`, `GET/PUT/DELETE /api/disenos/{id}` | Cliente |
| Pedidos | `GET/POST /api/pedidos`, `GET /api/pedidos/{id}/seguimiento` | Cliente (seguimiento también Admin) |
| Admin Dashboard | `GET /api/admin/dashboard` | Admin |
| Admin Catálogos | CRUD `/api/admin/categorias`, `/muebles`, `/maderas`, `/acabados` | Admin |
| Admin Clientes | `GET /api/admin/clientes` | Admin |
| Admin Cotizaciones | `GET /api/admin/cotizaciones`, `PUT /api/admin/cotizaciones/{id}/confirmar` | Admin |
| Admin Pedidos/Pagos | `GET /api/admin/pedidos`, `PUT /api/admin/pedidos/{id}/estado`, `GET/POST /api/admin/pedidos/{id}/pagos` | Admin |
| Admin Reportes | `GET /api/admin/reportes/{tipo}`, `/{tipo}/pdf`, `/{tipo}/excel` | Admin |

---

## 5. Manual de Usuario

### Visitante
1. Ingresa a la página de inicio (`/`) para conocer los servicios, maderas, acabados y muebles destacados.
2. En **Catálogo** (`/catalogo`), filtra por categoría o busca por nombre.
3. En **Personalizar** (`/personalizar`), selecciona cualquiera de las 8 categorías, elige madera/acabado, captura medidas y calcula la **cotización estimada** en línea.

### Cliente
1. Regístrate en `/registro` (correo único, contraseña de al menos 8 caracteres con letra y número, teléfono de 10 dígitos) o inicia sesión en `/login`.
2. Desde **Personalizar**, guarda hasta **20 diseños**.
3. En **Mis Diseños** (`/cliente/disenos`), puedes editar o eliminar diseños que aún no tengan pedido, o presionar **Solicitar pedido**.
4. En **Mis Pedidos** (`/cliente/pedidos`), revisa tus pedidos, consulta el indicador visual de progreso de 6 estados, la bitácora histórica y los pagos registrados.

### Administrador
1. Inicia sesión con una cuenta `admin` (`admin@carpinteria.com` / `Admin1234`) para acceder a `/admin/dashboard`.
2. **Dashboard:** consulta los 8 indicadores KPI en vivo y las gráficas Chart.js.
3. **Categorías, Muebles, Maderas y Acabados:** gestiona el catálogo con tablas dinámicas (DataTables), carga de imágenes y baja lógica automática si un mueble tiene diseños asociados.
4. **Cotizaciones y Diseños:** revisa especificaciones y confirma el precio final (`confirmada`).
5. **Pedidos y Pagos:** avanza el estado paso a paso (`Pendiente → En revisión → Aceptado → En fabricación → Terminado → Entregado`) registrando comentarios en la bitácora y registra pagos (efectivo, transferencia, tarjeta) con control de saldo y comprobante.
6. **Reportes PDF / Excel:** consulta y descarga reportes de clientes, muebles, cotizaciones, pedidos y pagos con filtros por fecha.

---

## 6. Lista de Pruebas Realizadas

| Prueba | Resultado |
| --- | --- |
| Inspección y verificación de los 20 modelos Eloquent y sus 42 relaciones en MariaDB | Aprobada (0 errores) |
| Compilación de producción frontend (`npm run build` / Vite 7) | Aprobada (186 módulos) |
| `CarpinteriaApiTest::test_catalogo_publico_y_estimacion_de_las_8_personalizaciones` | Aprobada |
| `CarpinteriaApiTest::test_registro_login_bloqueo_5_intentos_y_roles` | Aprobada |
| `CarpinteriaApiTest::test_flujo_completo_diseno_pedido_cotizacion_estados_pagos_y_reportes` | Aprobada (incluye PDF y XLSX reales) |
| `CarpinteriaApiTest::test_reglas_formula_exacta_inactividad_30min_y_proteccion_precios_confirmados` | Aprobada (78 aserciones totales) |
