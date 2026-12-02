# Manual Técnico - Sistema EMS (E-Bike Management System)

**Versión del documento:** 1.2 | **Fecha:** 2 de diciembre 2026 | **Responsable:** Erick Samuel Moreno Toro – Emanuel Rueda Urrea

---

## Índice

1. [Introducción y descripción general](#1-introducción-y-descripción-general)
   - [1.1 Propósito](#11-propósito)
   - [1.2 Arquitectura](#12-arquitectura)
   - [1.3 Componentes principales](#13-componentes-principales)
2. [Advertencias de seguridad y EPP](#2-advertencias-de-seguridad-y-epp)
   - [2.1 Seguridad de la información](#21-seguridad-de-la-información)
   - [2.2 Seguridad física en el taller](#22-seguridad-física-en-el-taller)
3. [Especificaciones técnicas](#3-especificaciones-técnicas)
   - [3.1 Requisitos mínimos de hardware](#31-requisitos-mínimos-de-hardware)
4. [Instrucciones de instalación / puesta en marcha](#4-instrucciones-de-instalación--puesta-en-marcha)
5. [Guía de operación](#5-guía-de-operación)
   - [5.1 Iniciar y cerrar sesión](#51-iniciar-y-cerrar-sesión)
   - [5.2 Gestionar el perfil](#52-gestionar-el-perfil)
   - [5.3 Dashboard (Centro de Control Operativo)](#53-dashboard-centro-de-control-operativo)
   - [5.4 Registro de intervenciones (Mantenimiento)](#54-registro-de-intervenciones-mantenimiento)
   - [5.5 Ficha de diagnóstico y costos](#55-ficha-de-diagnóstico-y-costos)
   - [5.6 Inventario y repuestos](#56-inventario-y-repuestos)
   - [5.7 Auditoría y trazabilidad](#57-auditoría-y-trazabilidad)
   - [5.8 Funciones de administrador](#58-funciones-de-administrador)
6. [Mantenimiento y limpieza](#6-mantenimiento-y-limpieza)
7. [Resolución de problemas (Troubleshooting)](#7-resolución-de-problemas-troubleshooting)
- [Anexo A. Referencia de figuras del manual fuente](#anexo-a-referencia-de-figuras-del-manual-fuente)

---

## 1. Introducción y descripción general

### 1.1 Propósito

El **EMS (E-Bike Management System)** es una aplicación web para gestionar la operación de talleres de bicicletas eléctricas. Centraliza cuatro funciones:

- Control de acceso del personal autorizado.
- Registro y seguimiento de intervenciones (órdenes de mantenimiento) por bicicleta.
- Control de inventario de repuestos.
- Auditoría cronológica de los cambios de estado de cada unidad.

Este manual describe cómo instalar, operar, mantener y diagnosticar el sistema en su entorno localhost (Laragon / PHP PDO / MySQL).

### 1.2 Arquitectura

El sistema sigue el patrón **MVC (Modelo-Vista-Controlador)**. La capa de persistencia usa PHP Data Objects (PDO) con consultas preparadas, lo que previene inyecciones SQL y protege la integridad referencial de la base de datos local.

La organización lógica de los archivos y directorios del proyecto se presenta a continuación. Esta estructura separa la configuración, la lógica de negocio, el acceso a datos, la interfaz de usuario y la documentación técnica.

```text
ebike_mantenimiento/
│
├── config/
│   ├── conexion.php                 # Conexión PDO robusta con fallback automático de credenciales
│   ├── procesarLogin.php            # Procesamiento seguro de login con session_regenerate_id
│   └── procesarLogout.php           # Destrucción limpia de sesión y redirección
│
├── controllers/
│   ├── MaintenanceController.php    # Controlador de acciones POST (guardar y actualizar_estado)
│   ├── InventoryController.php      # Controlador de acciones de inventario (guardar y actualizar_stock)
│   ├── RegisterController.php       # Registro de técnicos
│   ├── DeactivateController.php     # Desactivación de técnicos (solo administrador)
│   ├── ProfileController.php        # Actualización de perfil de usuario
│   ├── GuardarTemaController.php    # Guardado de preferencia de tema
│   ├── obtener_mantenimientos.php   # Endpoint JSON protegido con sesión para mantenimientos
│   ├── obtener_inventario.php       # Endpoint JSON protegido con sesión para consultar repuestos
│   ├── obtener_auditoria.php        # Endpoint JSON para auditoría
│   └── obtener_bicicletas.php       # Endpoint JSON para bicicletas
│
├── models/
│   ├── MantenimientoModel.php       # Modelo PDO para registro y actualización en MySQL
│   ├── InventarioModel.php          # Modelo PDO para catálogo de repuestos y control de stock
│   └── Usuario.php                  # Modelo PDO de usuario con verificación bcrypt
│
├── frontend/
│   ├── index.php                    # Dashboard principal (Inicio)
│   ├── assets/
│   │   ├── css/
│   │   │   ├── styles.css           # Estilos globales, animaciones y clases de soporte
│   │   │   ├── input.css            # CSS fuente de Tailwind (directivas @tailwind)
│   │   │   ├── output.css           # CSS compilado y minificado por @tailwindcss/cli
│   │   │   ├── loginstyles.css      # Estilos del módulo de login
│   │   │   ├── logoutstyles.css     # Estilos de pantalla de sesión cerrada
│   │   │   └── unauthorizedstyles.css # Estilos de pantalla de acceso denegado
│   │   ├── img/
│   │   │   ├── ems.png              # Logotipo oficial EMS (claro)
│   │   │   ├── ems_dark.png         # Logotipo oficial EMS (oscuro)
│   │   │   ├── login_img.jpg        # Imagen decorativa del módulo de login
│   │   │   └── logout_img.jpg       # Imagen decorativa de pantalla de cierre de sesión
│   │   └── js/
│   │       ├── components.js        # Utilidades (escapeHtml, getStatusBadge, formatDate, toggleMenu)
│   │       ├── data.js              # Sincronización con BD (fetchBackendOrders) y datos locales
│   │       ├── chart.umd.min.js     # Librería de gráficos para el dashboard
│   │       └── sweetalert2@11.js    # Librería de alertas modales (SweetAlert2)
│   └── views/
│       ├── login.php                # Formulario de autenticación
│       ├── logout.php               # Confirmación de salida
│       ├── unauthorized.php         # Pantalla de acceso no autorizado
│       ├── maintenance.php          # Tabla operativa y cambio de estados en BD
│       ├── detail.php               # Diagnóstico y registro de nueva orden
│       ├── inventory.php            # Gestión de repuestos y stock
│       ├── audit.php                # Historial y auditoría de cambios
│       ├── profile.php              # Perfil del usuario activo
│       ├── register.php             # Registro de nuevos técnicos
│       ├── edit_profile.php         # Edición de perfil de usuario
│       ├── deactivate.php           # Desactivación de técnicos
│       ├── cajetilla1.php           # Componente/vista auxiliar (cajetilla 1)
│       ├── cajetilla2.php           # Componente/vista auxiliar (cajetilla 2)
│       └── cajetilla3.php           # Componente/vista auxiliar (cajetilla 3)
│
├── doc/                             # Documentación técnica y diagramas de arquitectura
│   ├── C1_context.mmd               # Diagrama C1 (Contexto) - Mermaid
│   ├── C2_container.mmd             # Diagrama C2 (Contenedores) - Mermaid
│   ├── C3_component.mmd             # Diagrama C3 (Componentes) - Mermaid
│   ├── modelo_relacional.mmd        # Modelo relacional de base de datos - Mermaid
│   ├── diagrama_flujo.mmd           # Diagrama de flujo de procesos - Mermaid
│   ├── casos_uso_por_rol.mmd        # Casos de uso por rol - Mermaid
│   ├── Manual_Tecnico_EMS.docx      # Manual técnico del sistema
│   ├── MANUAL_TECNICO.md            # Manual técnico en Markdown
│   ├── Manual_Usuario_EMS.docx      # Manual de usuario del sistema
│   ├── MANUAL_USUARIO.md            # Manual de usuario en Markdown
│   ├── Arquitectura_visual.jpg      # Imagen de arquitectura visual
│   └── Modelo_logico.jpg            # Imagen del modelo lógico
│
├── uploads/                         # Directorio de archivos subidos (ej. imágenes de repuestos)
├── bd.sql                           # Esquema y datos semilla corregidos y optimizados
├── package.json                     # Configuración de npm y scripts de Tailwind CSS
├── package-lock.json                # Bloqueo de versiones de dependencias npm
├── .gitignore                       # Archivos y directorios ignorados por Git
└── README.md                        # Documentación técnica completa
```

> **Nota:** Para ampliar la información sobre la configuración, las dependencias, los comandos de instalación y otros detalles técnicos del proyecto, consulte el archivo `README.md` ubicado en el directorio raíz.

### 1.3 Componentes principales

| Componente | Función |
| :--- | :--- |
| **Autenticación y perfil** | Inicio y cierre de sesión; consulta y edición de datos del usuario activo. |
| **Centro de Control Operativo (Dashboard)** | Muestra indicadores (KPI) en tiempo real: unidades operativas, entregas programadas y alertas críticas. |
| **Mantenimiento e intervenciones** | Búsqueda, filtrado, creación y actualización de órdenes; ficha de diagnóstico y costos. |
| **Inventario y repuestos** | Catálogo de repuestos, alertas de bajo stock y alta de nuevos repuestos con SKU y costo. |
| **Auditoría y trazabilidad** | Línea de tiempo con responsable, fecha y nota de diagnóstico por cambio de estado. |
| **Base de datos MySQL** | Tablas `usuarios`, `bicicletas`, `mantenimiento`, `inventario` y `auditoria`, enlazadas por claves foráneas. |

---

## 2. Advertencias de seguridad y EPP

El EMS es software y no exige EPP para usarse. Sin embargo, el sistema se opera en un taller donde se manipulan bicicletas eléctricas y baterías. Esta sección cubre ambos frentes.

### 2.1 Seguridad de la información

- **No comparta credenciales:** Cada persona usa su propia cuenta; el sistema registra el usuario en `$_SESSION['id_usuario']` y su rol en `$_SESSION['rol']`.
- **Cierre sesión:** Al terminar el turno o al dejar el equipo desatendido.
- **No elimine registros en uso:** Bicicletas, órdenes o repuestos con relaciones activas. Las claves foráneas lo bloquearán y generarán un error.
- **Respalde la base de datos:** Antes de cualquier actualización o cambio estructural.
- **Entorno localhost:** El sistema está documentado para uso local. Antes de exponerlo en red, defina las medidas de seguridad pertinentes.

### 2.2 Seguridad física en el taller

| Riesgo | Control mínimo sugerido (validar con el responsable de seguridad) |
| :--- | :--- |
| **Riesgo eléctrico en baterías y sistemas de tracción** | Desconectar la batería antes de intervenir; usar herramienta aislada. |
| **Proyección de partículas o fluidos (frenos hidráulicos, limpieza)** | Gafas de seguridad y guantes. |
| **Manipulación y almacenamiento de baterías** | Seguir las indicaciones del fabricante. |

---

## 3. Especificaciones técnicas

### 3.1 Requisitos mínimos de hardware

Los requisitos se establecen para una instalación local en la que el servidor web, PHP y MySQL se ejecutan en el mismo equipo. EMS realiza principalmente operaciones de gestión, consultas a la base de datos, actualización de registros y visualización de información mediante el navegador.

| Componente | Mínimo | Recomendado |
| :--- | :--- | :--- |
| **Procesador (CPU)** | 2 núcleos, arquitectura x86-64 de 64 bits. | 4 núcleos o superior, arquitectura x86-64. |
| **Memoria RAM** | 4 GB. | 8 GB o superior. |
| **Almacenamiento** | 2 GB de espacio libre para instalación inicial. | 10 GB o superior; preferiblemente SSD. |
| **Unidad** | HDD o SSD. | SSD para mejorar los tiempos de lectura y escritura de MySQL. |
| **GPU** | Gráficos integrados; no se requiere GPU dedicada. | Gráficos integrados o dedicados, sin requisitos especiales. |
| **Red** | Conexión Ethernet o Wi-Fi estable. | Ethernet de 100 Mbps o superior. |
| **Pantalla** | Resolución de 1366 × 768 píxeles. | Resolución de 1920 × 1080 píxeles. |
| **Periféricos** | Monitor, teclado y ratón. | Periféricos convencionales; no se requieren sensores ni dispositivos especializados. |

#### Justificación y dimensionamiento

- **CPU y memoria:** El servidor ejecuta PHP y MySQL y atiende solicitudes de autenticación, mantenimiento, inventario, auditoría y consultas del dashboard. Dos núcleos y 4 GB de RAM constituyen una referencia básica; 4 núcleos y 8 GB ofrecen margen para varios procesos y usuarios concurrentes.
- **Almacenamiento:** Se reserva espacio para el código fuente, la base de datos, archivos cargados, registros y copias de seguridad. El espacio requerido crecerá según el volumen de órdenes, repuestos, auditorías e imágenes almacenadas.
- **GPU y periféricos:** La interfaz se presenta en un navegador y los gráficos se generan mediante tecnologías web. No se identifica necesidad de procesamiento gráfico especializado, sensores, lectores ni conexión directa con componentes electrónicos de las bicicletas.
- **Red:** En el entorno localhost documentado, el acceso puede realizarse desde el mismo equipo. Si se habilita el acceso desde otros equipos de la red, se requiere conectividad estable entre los clientes y el servidor.

#### Escenario de referencia según concurrencia

| Escenario | Usuarios simultáneos de referencia | Configuración orientativa |
| :--- | :--- | :--- |
| **Básico** | 1 a 5 | 2 núcleos y 4 GB de RAM. |
| **Intermedio** | 6 a 15 | 4 núcleos y 8 GB de RAM. |
| **Ampliado** | 16 a 30 | 4 a 8 núcleos y 16 GB de RAM. |

> Los rangos de concurrencia y las configuraciones indicadas son estimaciones de dimensionamiento, no límites máximos comprobados mediante pruebas de carga. Para despliegues con mayor volumen de datos o usuarios, se recomienda medir el consumo real de CPU, memoria, disco y red.
>
> **Supuestos:** Se considera una instalación local con Apache, PHP y MySQL en el mismo equipo, uso administrativo habitual y volúmenes de información moderados. Los requisitos deberán ajustarse si se almacenan grandes cantidades de imágenes, se habilita acceso concurrente elevado o se separa la base de datos del servidor web.

### 3.2 Ficha técnica del software

| Parámetro | Valor |
| :--- | :--- |
| **Nombre del sistema** | E-Bike Management System (EMS) |
| **Patrón arquitectónico** | MVC |
| **Entorno documentado** | Localhost: Laragon / PHP PDO / MySQL |
| **Acceso a datos** | PHP Data Objects (PDO), consultas preparadas |
| **Modo de errores PDO** | `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` |
| **Variables de sesión** | `$_SESSION['id_usuario']`, `$_SESSION['rol']` |
| **Tablas principales** | `usuarios`, `bicicletas`, `mantenimiento`, `inventario`, `auditoria` |
| **Estados de mantenimiento** | Pendiente, En Proceso, Listo, Crítico |
| **Impuesto aplicado en costos** | 16 % |
| **Búsqueda en mantenimiento** | Por ID de bicicleta, modelo o servicio |
| **Versión de Laragon** | 8.6.1 |
| **Versión de PHP** | 8.3.30 |
| **Versión de MySQL / MariaDB** | 8.4.3 / 11.8 LTS |
| **Navegadores compatibles** | Google Chrome / Microsoft Edge |
| **Nombre de la base de datos** | `ebike_mantenimiento` |
| **URL base de la aplicación** | `http://localhost/ebike_mantenimiento` |
| **URL de acceso/login** | `http://localhost/ebike_mantenimiento/frontend/views/login.php` |
| **Ruta física/local** | `C:\laragon\www\ebike_mantenimiento` |
| **Requisitos mínimos de hardware** | Consulte la sección 3.1. Los valores se presentan como referencia para una instalación local. |
| **Roles de usuario disponibles** | Administrador, Técnico, Gerente |
| **Algoritmo de hash de contraseñas** | `$passwordHash = password_hash($password, PASSWORD_BCRYPT);` |

---

## 4. Instrucciones de instalación / puesta en marcha

1. Instale **Laragon** en el equipo.
2. Inicie los servicios **Apache** y **MySQL** desde el panel de control de Laragon. Verifique que ambos aparezcan en ejecución.
3. Copie la carpeta del proyecto EMS (`ebike_mantenimiento`) al directorio web de Laragon (`www`).
4. Cree la base de datos en MySQL e importe el script SQL (`bd.sql`) que genera la misma.
5. Configure la conexión PDO con servidor, base de datos, usuario y contraseña en `ebike_mantenimiento/config/conexion.php`. Confirme que `PDO::ATTR_ERRMODE` esté en `PDO::ERRMODE_EXCEPTION`.
6. Cree el usuario administrador inicial.
7. Abra la aplicación en el navegador apuntando a `http://localhost/ebike_mantenimiento` (ubicada físicamente en `C:\laragon\www\ebike_mantenimiento`). Debe aparecer el formulario de inicio de sesión (**Figura 1.1**).
8. **Verifique la instalación:**
   - Inicie sesión con el usuario administrador.
   - Confirme que el Dashboard carga sus indicadores.
   - Abra Mantenimiento, Inventario y Auditoría y verifique que no aparezcan errores.
   - Cierre sesión y confirme que regresa al formulario de acceso.

---

## 5. Guía de operación

### 5.1 Iniciar y cerrar sesión

1. Abra la aplicación e ingrese su correo y contraseña institucionales.
2. Pulse el botón de acceso. El sistema valida las credenciales contra la tabla de usuarios y verifica los hashes de acceso.
3. Si la validación es correcta, el sistema inicia su sesión y lo lleva al Dashboard.
4. Para salir, use la opción de cerrar sesión y confirme en el cuadro de diálogo.

> *[Imagen: Figura 1.1 - Interfaz de autenticación y validación de correo/contraseña]*

> *[Imagen: Figura 1.3 - Confirmación de cierre de sesión]*

### 5.2 Gestionar el perfil

- Consulte sus datos: nombre, rol, correo y teléfono.
- Actualice su información personal o cambie su contraseña de acceso desde el panel de perfil.

> *[Imagen: Figura 1.2 - Panel de visualización de perfil]*

### 5.3 Dashboard (Centro de Control Operativo)

- Revise al inicio del turno los KPI: unidades operativas, entregas programadas y alertas críticas.
- Los valores se calculan en tiempo real con consultas agregadas sobre las tablas del sistema.
- Atienda primero las alertas críticas.

> *[Imagen: Figura 2.1 - Vista general del Centro de Control Operativo y KPI]*

### 5.4 Registro de intervenciones (Mantenimiento)

| Acción | Procedimiento |
| :--- | :--- |
| **Buscar** | Escriba en el buscador el ID de la bicicleta, el modelo o el servicio. |
| **Filtrar** | Use el selector de estado: *Todos los estados*, *Pendiente*, *En Proceso*, *Listo* o *Crítico*. |
| **Crear orden** | Pulse **Nueva Orden** y complete el formulario. |
| **Cambiar estado** | En la fila de la unidad, abra el selector de **Actualizar estado** y elija el nuevo estado. El cambio se refleja en la tabla de forma dinámica. |
| **Ver detalle** | Pulse la flecha de la columna **Detalles** para abrir la ficha de la orden. |

La tabla muestra: unidad, modelo, fecha de ingreso, estado actual, selector de estado y acceso a detalles.

> *[Imagen: Figura 2.2 - Filtrado por estados de mantenimiento]*

> *[Imagen: Figura 2.3 - Actualización dinámica de estado en tabla]*

### 5.5 Ficha de diagnóstico y costos

- Cada orden incluye un desglose técnico con repuestos, horas de mano de obra e impuestos (16 %).
- El sistema calcula automáticamente el presupuesto total estimado cuando usted modifica estos valores.
- Registre el diagnóstico completo antes de pasar la orden a **Listo**.

> *[Imagen: Figura 2.4 - Formulario de diagnóstico técnico y desglose de costos]*

### 5.6 Inventario y repuestos

1. Abra el módulo de **Inventario** para ver el catálogo general (frenos hidráulicos, baterías, transmisiones y neumáticos, entre otros).
2. Revise las alertas de bajo stock.
3. Para registrar un repuesto nuevo, abra el modal de alta y complete el código SKU, el costo y los demás datos.
4. Guarde y confirme que el repuesto aparece en el catálogo.

> *[Imagen: Figura 3.1 - Catálogo general de repuestos]*

> *[Imagen: Figura 3.2 - Modal de registro de nuevo repuesto]*

#### 5.6.1 Reglas de uso

- No duplique códigos SKU.
- Un repuesto asociado a registros activos no puede eliminarse.

### 5.7 Auditoría y trazabilidad

1. Abra la línea de tiempo de la unidad que desea revisar.
2. Cada evento muestra el cambio de estado, el responsable en taller, la fecha y la nota de diagnóstico.
3. Use este módulo para reconstruir el historial de una bicicleta eléctrica y resolver reclamos.

> *[Imagen: Figura 3.3 - Línea de tiempo de auditoría y cambios de estado]*

### 5.8 Funciones de administrador

1. Acceda a las opciones exclusivas del rol **Administrador** desde la barra de navegación superior: **Registrar Técnico** y **Desactivar Técnico**.
2. Para dar de alta a un nuevo técnico, ingrese a **Registrar Técnico** y complete los campos obligatorios: nombre, apellido, correo electrónico, teléfono y contraseña (por defecto: `Tecnico123`).
3. Pulse **Registrar técnico** para guardar la cuenta en la tabla `usuarios` con su contraseña cifrada.
4. Para revocar el acceso de un miembro del personal, ingrese a **Desactivar Técnico**, ubique la cuenta en el listado de técnicos activos y pulse **Desactivar**.
5. Confirme la acción para impedir que el técnico vuelva a iniciar sesión sin eliminar su historial de intervenciones ni romper la integridad referencial.

> *[Imagen: Figura 3.4 - Formulario de registro de nuevos técnicos (rol Administrador)]*

> *[Imagen: Figura 3.5 - Panel de desactivación de técnicos con cuenta activa]*

---

## 6. Mantenimiento y limpieza

| Frecuencia | Tarea |
| :--- | :--- |
| **Diaria** | Verificar que Apache y MySQL estén en ejecución. Revisar alertas críticas y de bajo stock. Cerrar sesión al terminar el turno. |
| **Semanal** | Respaldar la base de datos. Revisar los registros de errores de PHP y Apache. Revisar las cuentas de usuario activas. |
| **Mensual** | Probar la restauración de un respaldo. Verificar integridad referencial y espacio en disco. Revisar actualizaciones de XAMPP/Laragon, PHP y MySQL antes de aplicarlas. |

### Limpieza de datos

- No elimine registros con relaciones activas; el sistema lo impedirá.
- Para dar de baja información, use el procedimiento aprobado.

---

## 7. Resolución de problemas (Troubleshooting)

| Síntoma | Causa probable | Solución |
| :--- | :--- | :--- |
| **No se puede iniciar sesión** | Correo o contraseña incorrectos; usuario inexistente en la tabla de usuarios. | Verifique las credenciales. Si persisten, solicite a un administrador restablecer la contraseña. |
| **La página no carga (error de conexión)** | Apache detenido. | Inicie Apache desde el panel de control (Laragon/XAMPP). |
| **Apache no inicia** | Puerto ocupado por otra aplicación. | Cierre el programa que usa el puerto o cambie el puerto de Apache. |
| **Error de conexión a la base de datos** | MySQL detenido o parámetros PDO incorrectos. | Inicie MySQL y revise la configuración de conexión en `conexion.php`. |
| **Se pierde la sesión o el sistema pide login de nuevo** | Sesión expirada o variables `$_SESSION['id_usuario']` / `$_SESSION['rol']` no inicializadas. | Inicie sesión de nuevo. Si se repite, revise la configuración de sesiones de PHP. |
| **Error al eliminar o actualizar un registro** | Violación de clave foránea: el registro está en uso. PDO lanza una excepción (`ERRMODE_EXCEPTION`). | Revise los registros relacionados. Elimine o reasigne primero los dependientes, o conserve el registro. |
| **El estado de una orden no cambia** | Error al guardar o excepción PDO. | Recargue la página, revise el log de errores y repita el cambio. |
| **El presupuesto total no coincide con lo esperado** | Valores de repuestos u horas incorrectos; el impuesto aplicado es 16 %. | Revise los valores ingresados en la ficha de diagnóstico. |
| **Un repuesto no aparece en el catálogo** | Alta no completada o error en el modal. | Repita el alta y verifique el SKU y el costo. |
| **El dashboard muestra datos vacíos o incorrectos** | Tablas sin datos o fallo en las consultas agregadas. | Verifique que las tablas contengan registros y revise el log de errores. |

> **Si el problema persiste:** Reúna el mensaje de error, la hora y la acción realizada, y escale al responsable técnico.

---

## Anexo A. Referencia de figuras del manual fuente

| Figura | Contenido |
| :--- | :--- |
| **1.1** | Interfaz de autenticación (correo y contraseña) |
| **1.2** | Panel de visualización de perfil |
| **1.3** | Confirmación de cierre de sesión |
| **2.1** | Vista general del Centro de Control Operativo y KPI |
| **2.2** | Filtrado por estados de mantenimiento |
| **2.3** | Actualización dinámica de estado en tabla |
| **2.4** | Formulario de diagnóstico técnico y desglose de costos |
| **3.1** | Catálogo general de repuestos |
| **3.2** | Modal de registro de nuevo repuesto |
| **3.3** | Línea de tiempo de auditoría y cambios de estado |
| **3.4** | Formulario de registro de nuevos técnicos (rol Administrador) |
| **3.5** | Panel de desactivación de técnicos con cuenta activa |