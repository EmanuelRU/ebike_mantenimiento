# 🚲 EMS — eBike Management System

Sistema integral de gestión de mantenimiento y taller para bicicletas eléctricas (e-Bikes), desarrollado con arquitectura **MVC ligera** en **PHP 8 + MySQL (PDO) + JavaScript Vanilla + Tailwind CSS** (compilado vía npm/@tailwindcss), con librerías Chart.js y SweetAlert2.

---

## 📋 Tabla de Contenido
1. [Propósito General](#-propósito-general)
2. [Estructura del Proyecto](#-estructura-del-proyecto)
3. [Resumen Detallado de Cambios Efectuados](#-resumen-detallado-de-cambios-efectuados)
   - [1. Base de Datos (`bd.sql`)](#1-base-de-datos-bdsql)
   - [2. Autenticación y Seguridad (`config/` y `views/login.php`)](#2-autenticación-y-seguridad-config-y-viewsloginphp)
   - [3. Controladores y Modelos (`controllers/` y `models/`)](#3-controladores-y-modelos-controllers-y-models)
   - [4. Capa de Datos y Componentes JS (`frontend/assets/js/`)](#4-capa-de-datos-y-componentes-js-frontendassetsjs)
   - [5. Vistas y Experiencia de Usuario (`frontend/views/` e `index.php`)](#5-vistas-y-experiencia-de-usuario-frontendviews-e-indexphp)
   - [6. Estilos Globales (`frontend/assets/css/`)](#6-estilos-globales-frontendassetscss)
4. [Elementos Eliminados o Limpiados](#-elementos-eliminados-o-limpiados)
5. [Guía de Credenciales y Pruebas](#-guía-de-credenciales-y-pruebas)
6. [Documentación Adicional (`doc/`)](#-documentación-adicional-doc)

---

## 🎯 Propósito General

**EMS (eBike Management System)** permite al equipo operativo y técnico gestionar el ciclo de vida de mantenimiento de la flota de bicicletas eléctricas:
- **Dashboard Central:** Monitoreo en tiempo real de unidades operativas, bicicletas en taller y alertas críticas.
- **Panel de Mantenimiento:** Registro de intervenciones, filtros por estado, búsqueda en vivo y actualización de estados directamente en la base de datos MySQL.
- **Detalle de Mantenimiento:** Registro técnico de diagnósticos, cálculo dinámico de repuestos, horas de mano de obra e impuestos, con persistencia en MySQL.
- **Inventario y Repuestos:** Control de stock con alertas visuales de nivel bajo y reposición.
- **Línea de Tiempo de Auditoría:** Trazabilidad de cambios de estado y diagnóstico técnico por unidad.
- **Control de Acceso por Roles (RBAC):** Acceso restringido para `Administrador`, `Gerente` y `Técnico`. Bloqueo y pantalla de advertencia para roles `Usuario` e `Invitado`.

---

## 📁 Estructura del Proyecto

```
ebike_mantenimiento/
│
├── config/
│   ├── conexion.php             # Conexión PDO robusta con fallback automático de credenciales
│   ├── procesarLogin.php        # Procesamiento seguro de login con session_regenerate_id
│   └── procesarLogout.php       # Destrucción limpia de sesión y redirección
│
├── controllers/
│   ├── MaintenanceController.php# Controlador de acciones POST (guardar y actualizar_estado)
│   ├── InventoryController.php  # Controlador de acciones de inventario (guardar y actualizar_stock)
│   ├── RegisterController.php   # Registro de técnicos
│   ├── DeactivateController.php # Desactivación de técnicos (solo administrador)
│   ├── ProfileController.php    # Actualización de perfil de usuario
│   ├── GuardarTemaController.php # Guardado de preferencia de tema
│   ├── obtener_mantenimientos.php # Endpoint JSON protegido con sesión para mantenimientos
│   ├── obtener_inventario.php   # Endpoint JSON protegido con sesión para consultar repuestos
│   ├── obtener_auditoria.php    # Endpoint JSON para auditoría
│   └── obtener_bicicletas.php   # Endpoint JSON para bicicletas
│
├── models/
│   ├── MantenimientoModel.php   # Modelo PDO para registro y actualización en MySQL
│   ├── InventarioModel.php      # Modelo PDO para catálogo de repuestos y control de stock
│   └── Usuario.php              # Modelo PDO de usuario con verificación bcrypt
│
├── frontend/
│   ├── index.php                # Dashboard principal (Inicio)
│   ├── assets/
│   │   ├── css/
│   │   │   ├── styles.css       # Estilos globales, animaciones y clases de soporte
│   │   │   ├── input.css        # CSS fuente de Tailwind (directivas @tailwind)
│   │   │   ├── output.css       # CSS compilado y minificado por @tailwindcss/cli
│   │   │   ├── loginstyles.css  # Estilos del módulo de login
│   │   │   ├── logoutstyles.css # Estilos de pantalla de sesión cerrada
│   │   │   └── unauthorizedstyles.css # Estilos de pantalla de acceso denegado
│   │   ├── img/
│   │   │   ├── ems.png          # Logotipo oficial EMS (claro)
│   │   │   ├── ems_dark.png     # Logotipo oficial EMS (oscuro)
│   │   │   ├── login_img.jpg    # Imagen decorativa del módulo de login
│   │   │   └── logout_img.jpg   # Imagen decorativa de pantalla de cierre de sesión
│   │   └── js/
│   │       ├── components.js    # Utilidades (escapeHtml, getStatusBadge, formatDate, toggleMenu)
│   │       ├── data.js          # Sincronización con BD (fetchBackendOrders) y datos locales
│   │       ├── chart.umd.min.js # Librería de gráficos para el dashboard
│   │       └── sweetalert2@11.js # Librería de alertas modales (SweetAlert2)
│   └── views/
│       ├── login.php            # Formulario de autenticación
│       ├── logout.php           # Confirmación de salida
│       ├── unauthorized.php     # Pantalla de acceso no autorizado
│       ├── maintenance.php      # Tabla operativa y cambio de estados en BD
│       ├── detail.php           # Diagnóstico y registro de nueva orden
│       ├── inventory.php        # Gestión de repuestos y stock
│       ├── audit.php            # Historial y auditoría de cambios
│       ├── profile.php          # Perfil del usuario activo
│       ├── register.php         # Registro de nuevos técnicos
│       ├── edit_profile.php     # Edición de perfil de usuario
│       ├── deactivate.php       # Desactivación de técnicos
│       ├── cajetilla1.php       # Componente/vista auxiliar (cajetilla 1)
│       ├── cajetilla2.php       # Componente/vista auxiliar (cajetilla 2)
│       └── cajetilla3.php       # Componente/vista auxiliar (cajetilla 3)
│
├── doc/                         # Documentación técnica y diagramas de arquitectura
│   ├── C1_context.mmd           # Diagrama C1 (Contexto) - Mermaid
│   ├── C2_container.mmd         # Diagrama C2 (Contenedores) - Mermaid
│   ├── C3_component.mmd         # Diagrama C3 (Componentes) - Mermaid
│   ├── modelo_relacional.mmd    # Modelo relacional de base de datos - Mermaid
│   ├── diagrama_flujo.mmd       # Diagrama de flujo de procesos - Mermaid
│   ├── casos_uso_por_rol.mmd    # Casos de uso por rol - Mermaid
│   ├── Manual_Tecnico_EMS.docx  # Manual técnico del sistema
│   ├── MANUAL_TECNICO.md        # Manual técnico en Markdown
│   ├── Manual_Usuario_EMS.docx  # Manual de usuario del sistema
│   ├── MANUAL_USUARIO.md        # Manual de usuario en Markdown
│   ├── Arquitectura_visual.jpg  # Imagen de arquitectura visual
│   └── Modelo_logico.jpg        # Imagen del modelo lógico
│
├── uploads/                     # Directorio de archivos subidos (ej. imágenes de repuestos)
├── bd.sql                       # Esquema y datos semilla corregidos y optimizados
├── package.json                 # Configuración de npm y scripts de Tailwind CSS
├── package-lock.json            # Bloqueo de versiones de dependencias npm
├── .gitignore                   # Archivos y directorios ignorados por Git
└── README.md                    # Documentación técnica completa
```

---

## 🛠️ Resumen Detallado de Cambios Efectuados

A continuación se detalla cada cambio aplicado, organizado por componente, con la justificación técnica de por qué era necesario.

### 1. Base de Datos (`bd.sql`)
- **Normalización del Enum de Estados (`mantenimientos.estado`):**  
  Se unificó el enum a `enum('pendiente','en_proceso','critico','listo')`. Anteriormente la BD contenía `'crítico'` (con tilde) y `'completado'`, mientras el frontend y los controladores usaban `'critico'` (sin tilde) y `'listo'`, provocando excepciones PDO por valor inválido de enum en MySQL estricto.
- **Incorporación de la columna `modelo` en `mantenimientos`:**  
  `MantenimientoModel.php` ejecutaba `INSERT INTO mantenimientos (... modelo)` y `maintenance.php` intentaba leer `fila.modelo`, pero la tabla carecía de dicha columna en el volcado original. Se añadió `modelo varchar(50) DEFAULT NULL` y se poblaron las filas semilla (6–10) con sus respectivos modelos (`Eco-1`, `Urban-2`, `Mountain-3`, `Speed-4`, `City-5`).
- **Ampliación de la tabla `inventario_costos_arreglos`:**  
  La tabla original solo contemplaba costos y cantidad genérica. Se incorporaron las columnas `sku` (código único de pieza), `categoria` (Transmisión, Frenos, Sistema Eléctrico, Suspensión, etc.), `stock_minimo` (umbral para alertas visuales) e `imagen` (URL o icono visual de la pieza), alineando el esquema relacional con las necesidades reales de la interfaz.
- **Corrección de índices en `bicicletas`:**  
  Se eliminó la restricción `UNIQUE KEY modelo (modelo)` que impedía tener dos bicicletas del mismo modelo, conservando la unicidad sobre `codigo_qr` y `num_serie`.
- **Adición de `AUTO_INCREMENT`:**  
  Se habilitó `AUTO_INCREMENT` para las tablas `bicicletas` (`id_bicicleta`) y `estacion` (`id_estacion`), que eran las únicas tablas numéricas sin autoincremento.
- **Habilitación de contraseñas para usuarios de prueba:**  
  Los usuarios 2, 3, 4 y 5 tenían el hash vacío en el volcado. Se les asignó el hash bcrypt de la contraseña `1234` y se activó al usuario técnico 3 (`carlangas777@mail.com`) para permitir pruebas reales con todos los roles.

---

### 2. Autenticación y Seguridad (`config/` y `views/login.php`)
- **`config/conexion.php`:**  
  Se configuró el acceso por defecto con contraseña vacía (estándar en Laragon/XAMPP) y un fallback automático a `'secreto'`. Además, se evitaron fugas de información interna en caso de fallo crítico, registrando el error en el log del servidor y mostrando un mensaje amigable.
- **`config/procesarLogin.php`:**  
  - Eliminados los `echo "<script>alert(...)</script>"` que se ejecutaban antes del `<!DOCTYPE>` de `login.php`, los cuales rompían la renderización del navegador forzándolo a *modo quirks*.
  - Los errores ahora se centralizan en `$errores["general"] = "Credenciales incorrectas."`, impidiendo la enumeración maliciosa de correos registrados.
  - Implementado `session_regenerate_id(true)` tras una autenticación exitosa para prevenir ataques de fijación de sesión (*Session Fixation*).
  - Validación del estado del usuario: cuentas con `estado != 'activo'` son rechazadas.
  - Control de acceso por rol: usuarios con roles `Usuario` o `Invitado` son redirigidos a `unauthorized.php`.
- **`frontend/views/login.php`:**  
  - Se sanitizó el campo `value="<?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, 'UTF-8') ?>"` para prevenir XSS reflejado.
  - Se muestra el contenedor de alerta de error estilizado cuando fallan las credenciales.
  - Redirección automática al dashboard si un usuario con sesión activa intenta abrir la pantalla de login.
- **`frontend/views/unauthorized.php` y `logout.php`:**  
  - Se retiró la inclusión innecesaria de `procesarLogin.php` (que solo actúa ante peticiones POST).
  - En `unauthorized.php` se corrigieron los textos informativos para reflejar con precisión los roles autorizados (`Administrador`, `Gerente` o `Técnico`).

---

### 3. Controladores y Modelos (`controllers/` y `models/`)
- **`controllers/MaintenanceController.php`:**  
  - Se agregó `session_start()` y comprobación obligatoria de sesión para impedir escrituras no autorizadas.
  - Corrección de la variable de sesión: se sustituyó `$_SESSION['id_usuario']` por `$_SESSION['id_usuarios']` (clave real en plural), corrigiendo el bug donde `id_tecnico` siempre se guardaba como `1`.
  - Se restringió la ejecución exclusivamente a peticiones `POST`.
  - Estructuración estricta mediante `switch ($action)`:
    - `actualizar_estado`: Normaliza el estado entrante (soporta `'crítico'` o `'critico'`) y valida que pertenezca a la lista permitida antes de llamar al modelo.
    - `guardar`: Valida que `tipo_mantenimiento` y `detalles_problema` no vengan vacíos, limpia caracteres monetarios (`$`, `,`) en el costo, y persiste el mantenimiento en MySQL con estado inicial `'pendiente'`.
- **`models/MantenimientoModel.php`:**  
  - Se eliminó el `require_once "../config/conexion.php"` con ruta relativa frágil (el controlador ya provee la instancia `$pdo` mediante inyección de dependencias).
  - Tipado de datos y uso seguro de sentencias preparadas con parámetros nombrados.
- **`controllers/obtener_mantenimientos.php`:**  
  - Se protegió el endpoint con verificación de sesión (`HTTP 401` en JSON si no está autenticado).
  - Se eliminó la exposición de `$e->getMessage()` en errores PDO (`HTTP 500` con mensaje seguro).
  - La consulta SQL usa `COALESCE(NULLIF(m.modelo, ''), b.modelo, 'EcoBike')` para garantizar que el modelo de la bicicleta siempre se retorne, incluso en registros donde solo existía la relación por `id_bicicleta`.
- **`models/Usuario.php` y `controllers/AuthController.php`:**  
  - Se corrigió `Usuario::login()` para utilizar `password_verify` en lugar de comparación en texto plano, y se actualizaron los nombres de columnas a `id_usuarios` y `nombre_rol`.
  - Se removió la inclusión cruzada con efectos secundarios de `procesarLogin.php` en `AuthController.php`.
- **`models/InventarioModel.php` (Nuevo):**  
  - Modelo para la gestión integral de repuestos en la tabla `inventario_costos_arreglos`.
  - Implementa la rutina de auto-migración `asegurarColumnas()` que verifica dinámicamente si la tabla posee las columnas `sku`, `categoria`, `stock_minimo` e `imagen`, añadiéndolas de manera transparente con `ALTER TABLE` si no estuvieran presentes.
  - Métodos preparados: `obtenerTodos()`, `registrarRepuesto($datos)` con cálculo de costos totales, y `actualizarStock($id, $nuevoStock)`.
- **`controllers/InventoryController.php` (Nuevo):**  
  - Gestiona las acciones POST de inventario con control de sesión:
    - `guardar`: Valida nombre, categoría, existencias, precios y proveedor. Genera SKU automático si no se suministra (`REP-XXX`), asigna imágenes por defecto según la categoría, sanitiza los costos monetarios e inserta el repuesto en MySQL. Responde con JSON para peticiones AJAX o redirige a la vista.
    - `actualizar_stock`: Valida el nuevo stock numérico no negativo y actualiza la fila correspondiente en la base de datos MySQL.
- **`controllers/obtener_inventario.php` (Nuevo):**  
  - Endpoint JSON protegido con comprobación de sesión (`HTTP 401`) que extrae el listado completo de repuestos desde MySQL para sincronizar el estado visual del frontend.

---

### 4. Capa de Datos y Componentes JS (`frontend/assets/js/`)
- **`frontend/assets/js/components.js`:**  
  - Creada la función `escapeHtml(str)` para sanitizar texto antes de incrustarlo en plantillas dinámicas con `innerHTML`, mitigando riesgos de XSS almacenado.
  - Modificada la función `initials(name)` para validar que el argumento sea una cadena no vacía, devolviendo `'--'` por defecto y evitando excepciones de tipo `Cannot read properties of undefined (reading 'split')`.
  - Se amplió `getStatusMeta()` para reconocer `'crítico'`, `'critico'`, `'completado'` y `'listo'`, garantizando que las etiquetas y colores coincidan siempre.
  - Se centralizó la lógica del menú desplegable de usuario (`toggleMenu` y cierre por clic exterior).
- **`frontend/assets/js/data.js`:**  
  - En `loadData()`, el bloque `catch` ahora devuelve una copia profunda limpia (`JSON.parse(JSON.stringify(defaultData))`) en lugar de retornar la referencia original en caso de JSON corrupto.
  - Se implementó la función unificada `fetchBackendOrders(callback)`:
    - Detecta automáticamente si se ejecuta desde `frontend/` o desde `frontend/views/`.
    - Mapea las órdenes de MySQL al formato consumido por la interfaz (`id: 'BK-' + fila.id_manten`, `model`, `entryDate`, `status`, `serviceType`, `diagnosis`, `cost`, `client`).
    - Normaliza estados (`crítico` a `critico`, `completado` a `listo`).
    - Manejo de fallback: si la conexión de BD no responde, conserva los datos locales sin romper la interfaz.
  - Se implementó `fetchBackendInventory(callback)`:
    - Consulta el endpoint `obtener_inventario.php`.
    - Mapea las columnas de MySQL (`id_repuesto`, `nombre_rep`, `cantidad_disponible`, `precio_actual`, `costo_repuestos`, etc.) a los objetos consumidos por la vista de inventario.
    - Sincroniza el catálogo de repuestos en tiempo real con MySQL.

---

### 5. Vistas y Experiencia de Usuario (`frontend/views/` e `index.php`)
- **`frontend/views/detail.php`:**  
  - **Alineación y consistencia del Navbar:** Se corrigió la cabecera `<header>` y `<nav>` que se mostraba en el centro debido a un contenedor intermedio `flex justify-between`. Ahora implementa la misma estructura (`justify-end w-full`) con sus iconos Material Symbols y la pestaña activa de "Mantenimiento", alineándose a la perfección con las demás vistas.
  - **Corrección crítica de HTML:** La etiqueta `<form>` se abría dentro de la cabecera `<head>` y se cerraba de forma irregular dentro de un `<div>` interno. Se corrigió para que el `<form action="../../controllers/MaintenanceController.php?action=guardar" method="POST">` envuelva ordenadamente el grid de entrada y costos en el cuerpo de la página.
  - Se añadieron atributos `required` en los campos obligatorios: `#diagnostico`, `#tipo-mantenimiento` y `#modelo`.
  - Soporte tanto para ver detalles de órdenes existentes como para dar de alta nuevas órdenes sin redirecciones infinitas.
- **`frontend/views/maintenance.php`:**  
  - Corregido el evento `onclick` de la tarjeta "Crítico": anteriormente invocaba `app.filterByStatus('pendiente')`; ahora filtra correctamente por `'critico'`.
  - Se corrigió el subtítulo de la tarjeta "En Proceso" (decía erróneamente "Mantenimiento Preventivo").
  - En la tabla de intervenciones, el mensaje "No se encontraron órdenes" se ajustó a `colspan="6"` para cubrir las 6 columnas reales de la tabla.
  - El formulario de actualización rápida de estado ahora envía la ruta relativa robusta `../../controllers/MaintenanceController.php?action=actualizar_estado`.
  - Se sanitizan los valores de la tabla con `escapeHtml`.
- **`frontend/index.php` (Dashboard):**  
  - Sincronizado para cargar los datos reales de la BD mediante `fetchBackendOrders()`.
  - Se ajustó el badge de la tarjeta "Pendientes" (decía "Crítico" de manera confusa).
  - Sanitización en el renderizado de la tabla de órdenes recientes con `escapeHtml()`.
- **`frontend/views/audit.php`:**  
  - Sincronizado con las órdenes de la base de datos para poblar el selector de vehículos.
  - Si una orden de la base de datos aún no tiene entradas previas en el historial local, genera automáticamente el hito de recepción inicial en la línea de tiempo.
  - Se sanitizan notas y usuarios con `escapeHtml`.
- **`frontend/views/inventory.php`:**  
  - **Formulario Modal para Nuevos Repuestos:** Se eliminaron las llamadas primitivas a `window.prompt()` y se implementó un modal flotante completo (`#modal-nuevo`) con backdrop desenfocado y estilo Tailwind. El formulario permite ingresar: Nombre del Repuesto, SKU/Código, Categoría (Transmisión, Frenos, Sistema Eléctrico, Suspensión, Accesorios), Stock Inicial, Stock Mínimo de Alerta, Precio de Venta ($), Proveedor, Costo de Repuesto ($), Costo de Mano de Obra ($) y URL de Imagen.
  - **Persistencia Directa en Base de Datos MySQL:** El modal envía la solicitud por AJAX a `../../controllers/InventoryController.php?action=guardar`. Al guardarse con éxito, se almacena en la tabla `inventario_costos_arreglos`, se muestra confirmación visual con SweetAlert2 y se actualiza reactivamente la tabla y los contadores sin recargar la página. Cuenta con fallback automático a envío POST nativo.
  - **Actualización de Stock en MySQL:** La acción `editStock(id)` ahora sincroniza el nuevo valor de inventario mediante una petición asíncrona a `InventoryController.php?action=actualizar_stock`.
  - **Carga Dinámica:** Al iniciar el componente, ejecuta `fetchBackendInventory()` para poblar el catálogo directamente desde la base de datos MySQL.
  - Se cambió la clase `animate-slide-up` por `animate-slide-up-fade` (definida en `styles.css`).
  - Se corrigió el contraste del título principal (`text-primary` en lugar del tenue `text-primary-fixed-dim`).
  - Se renombró la etiqueta del menú móvil a "Mantenimiento" (decía "Servicio").
  - Sanitización completa de nombres, SKUs y categorías con `escapeHtml`.
- **`frontend/views/profile.php`:**  
  - Sanitización de las variables de sesión mostradas en pantalla con `htmlspecialchars()`.
  - Se extrajo el `<nav>` móvil que estaba erróneamente anidado dentro del `<header>`.
  - Se retiró el `require_once("../../config/conexion.php")` innecesario.
  - Redirección de guarda de sesión a `login.php` en lugar de `logout.php`.

---

### 6. Estilos Globales (`frontend/assets/css/`)
- **`frontend/assets/css/styles.css`:**  
  - Se eliminó el `@import` duplicado de Google Fonts en la línea 2, ya que todas las vistas incluyen las fuentes vía `<link>` en su `<head>`.
  - Se añadió la clase `.icon-fill` (`font-variation-settings: 'FILL' 1;`) requerida por los iconos de Material Symbols en el menú de navegación.

---

## 🗑️ Elementos Eliminados o Limpiados

1. **Scripts 404:** Se retiraron las referencias a `app.js` en las vistas, ya que dicho archivo no existía en el repositorio y causaba errores HTTP 404 en la consola del navegador.
2. **Navegación duplicada:** En `frontend/views/maintenance.php`, se eliminó un bloque secundario de `<nav>` de escritorio que había sido copiado por error antes de los `<script>`.
3. **Cargas dobles de JS:** Se eliminaron las inclusiones duplicadas de `data.js` y `components.js` que provocaban advertencias de redeclaración de constantes globales (`STORAGE_KEY`).
4. **Inclusiones innecesarias de base de datos:** Se eliminó `require_once("../../config/conexion.php")` en `profile.php`, puesto que solo consulta variables de sesión.
5. **Inclusiones huérfanas de login:** Se removió `include("../../config/procesarLogin.php")` en `logout.php` y `unauthorized.php`.
6. **Librerías CSS no utilizadas:** Se retiró el enlace a `bootstrap-icons.min.css` en `login.php` (la página utiliza iconos SVG inline).
7. **Código muerto en `data.js`:** Se eliminaron las estructuras redundantes `statuses` y `serviceTypes` dentro de `defaultData` que no eran consumidas por el script.
8. **Diálogos `window.prompt()` en Inventario:** Se eliminaron las alertas y capturas nativas de texto del navegador para la creación de repuestos, reemplazándolas por un formulario modal con validaciones, preview y respuesta reactiva.

---

## 📚 Documentación Adicional (`doc/`)

El directorio `doc/` contiene la documentación técnica completa y los diagramas de arquitectura del sistema:

| Archivo | Descripción |
|---------|-------------|
| `C1_context.mmd` | Diagrama C1 de Contexto (nivel de sistema) en Mermaid |
| `C2_container.mmd` | Diagrama C2 de Contenedores en Mermaid |
| `C3_component.mmd` | Diagrama C3 de Componentes en Mermaid |
| `modelo_relacional.mmd` | Modelo relacional de base de datos en Mermaid |
| `diagrama_flujo.mmd` | Diagrama de flujo de procesos del sistema |
| `casos_uso_por_rol.mmd` | Casos de uso detallados por rol de usuario |
| `Manual_Tecnico_EMS.docx` | Manual técnico del sistema (Word) |
| `MANUAL_TECNICO.md` | Manual técnico del sistema (Markdown) |
| `Manual_Usuario_EMS.docx` | Manual de usuario del sistema (Word) |
| `MANUAL_USUARIO.md` | Manual de usuario del sistema (Markdown) |
| `Arquitectura_visual.jpg` | Imagen de arquitectura visual del sistema |
| `Modelo_logico.jpg` | Imagen del modelo lógico de base de datos |

Los diagramas Mermaid (`.mmd`) pueden renderizarse con cualquier visor de Mermaid o la extensión correspondiente en editores como VS Code.

---

## 🔑 Guía de Credenciales y Pruebas

Para probar las funcionalidades y los diferentes niveles de acceso, se han configurado los siguientes usuarios en la base de datos:

| Rol | Correo Electrónico | Contraseña | Comportamiento Esperado |
|---|---|---|---|
| **Administrador** | `liliteamamos123@mail.com` | `1234` | Acceso completo al Dashboard y a todos los módulos. |
| **Gerente** | `sinideas@mail.com` | `1234` | Acceso completo al sistema de mantenimiento. |
| **Técnico** | `carlangas777@mail.com` | `1234` | Acceso operativo al taller, actualización y registro. |
| **Usuario** (Cliente) | `JgeNital@mail.com` | `1234` | Redirige a pantalla de **Acceso Restringido** (`unauthorized.php`). |
| **Invitado** | `thegoat@mail.com` | `1234` | Redirige a pantalla de **Acceso Restringido** (`unauthorized.php`). |

### Flujos de Prueba Recomendados:
1. **Autenticación con éxito:** Iniciar sesión con `liliteamamos123@mail.com` y clave `1234`. Redirige a `frontend/index.php`.
2. **Control de rol restringido:** Iniciar sesión con `JgeNital@mail.com` y clave `1234`. Redirige a `frontend/views/unauthorized.php`.
3. **Mantenimientos en MySQL:** Ir a `Mantenimiento`, cambiar el estado de cualquier unidad desde el menú desplegable en la tabla. La página enviará el formulario por POST a `MaintenanceController.php` y actualizará el registro en la BD MySQL.
4. **Creación de nueva orden:** Hacer clic en `Nueva Orden` o el botón flotante `+`. Llenar el formulario de diagnóstico y hacer clic en `Guardar Mantenimiento`. El registro se insertará en MySQL y aparecerá de inmediato en la tabla y en el Dashboard.
5. **Creación de repuesto en Inventario:** En el módulo de `Inventario`, presionar el botón `Nuevo`. Se abrirá el modal emergente con los campos de repuesto (Nombre, SKU, Categoría, Stock, Costos, etc.). Al hacer clic en `Guardar Repuesto`, los datos se persisten en la tabla `inventario_costos_arreglos` de MySQL y la interfaz se refresca automáticamente.
6. **Ajuste interactivo de stock:** En la tabla de inventario, hacer clic en el botón `Ajustar` de cualquier pieza. Ingresar la nueva cantidad y confirmar; el cambio se actualizará directamente en MySQL sin recargar la página.
7. **Cierre de sesión:** Abrir el menú de perfil superior y seleccionar `Cerrar Sesión`. La sesión se destruirá limpiamente y redirigirá a `views/logout.php`.
