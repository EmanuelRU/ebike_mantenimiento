# Manual Técnico - Sistema EMS (E-Bike Management System)

**Versión del documento:** [1.2] | **Fecha:** 12 de noviembre de 2026 | **Responsable:** [Erick Samuel Moreno Toro – Emanuel Rueda Urrea]

---

## Índice

- [1. Introducción y descripción general](#1-introducción-y-descripción-general)
  - [1.1 Propósito](#11-propósito)
  - [1.2 Arquitectura](#12-arquitectura)
  - [1.3 Componentes principales](#13-componentes-principales)
- [2. Advertencias de seguridad y EPP](#2-advertencias-de-seguridad-y-epp)
  - [2.1 Seguridad de la información](#21-seguridad-de-la-información)
  - [2.2 Seguridad física en el taller](#22-seguridad-física-en-el-taller)
- [3. Especificaciones técnicas](#3-especaciones-técnicas)
- [4. Instrucciones de instalación / puesta en marcha](#4-instrucciones-de-instalación--puesta-en-marcha)
- [5. Guía de operación](#5-guía-de-operación)
  - [5.1 Iniciar y cerrar sesión](#51-iniciar-y-cerrar-sesión)
  - [5.2 Gestionar el perfil](#52-gestionar-el-perfil)
  - [5.3 Dashboard (Centro de Control Operativo)](#53-dashboard-centro-de-control-operativo)
  - [5.4 Registro de intervenciones (Mantenimiento)](#54-registro-de-intervenciones-mantenimiento)
  - [5.5 Ficha de diagnóstico y costos](#55-ficha-de-diagnóstico-y-costos)
  - [5.6 Inventario y repuestos](#56-inventario-y-repuestos)
    - [5.6.1 Reglas de uso](#561-reglas-de-uso)
  - [5.7 Auditoría y trazabilidad](#57-auditoría-y-trazabilidad)
  - [5.8 Funciones de administrador](#58-funciones-de-administrador)
- [6. Mantenimiento y limpieza](#6-mantenimiento-y-limpieza)
- [7. Resolución de problemas (Troubleshooting)](#7-resolución-de-problemas-troubleshooting)
- [Anexo A. Referencia de figuras del manual fuente](#anexo-a-referencia-de-figuras-del-manual-fuente)
- [Anexo B. Lista de datos pendientes](#anexo-b-lista-de-datos-pendientes)

---

## 1. Introducción y descripción general

### 1.1 Propósito
El **EMS (E-Bike Management System)** es una aplicación web para gestionar la operación de talleres de bicicletas eléctricas. Centraliza cuatro funciones:
* Control de acceso del personal autorizado.
* Registro y seguimiento de intervenciones (órdenes de mantenimiento) por bicicleta.
* Control de inventario de repuestos.
* Auditoría cronológica de los cambios de estado de cada unidad.

Este manual describe cómo instalar, operar, mantener y diagnosticar el sistema en su entorno localhost (XAMPP / PHP PDO / MySQL).

### 1.2 Arquitectura
El sistema sigue el patrón **MVC (Modelo-Vista-Controlador)**. La capa de persistencia usa **PHP Data Objects (PDO)** con consultas preparadas, lo que previene inyecciones SQL y protege la integridad referencial de la base de datos local.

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
* No comparta credenciales. Cada persona usa su propia cuenta; el sistema registra el usuario en `$_SESSION['id_usuario']` y su rol en `$_SESSION['rol']`.
* Cierre sesión al terminar el turno o al dejar el equipo desatendido.
* No elimine registros en uso (bicicletas, órdenes o repuestos con relaciones activas). Las claves foráneas lo bloquearán y generarán un error.
* Respalde la base de datos antes de cualquier actualización o cambio estructural.
* **Entorno localhost:** el sistema está documentado para uso local. Antes de exponerlo en red, defina las medidas de seguridad.

### 2.2 Seguridad física en el taller

| Riesgo | Control mínimo sugerido (validar con el responsable de seguridad) |
| :--- | :--- |
| Riesgo eléctrico en baterías y sistemas de tracción | Desconectar la batería antes de intervenir; usar herramienta aislada. |
| Proyección de partículas o fluidos (frenos hidráulicos, limpieza) | Gafas de seguridad y guantes. |
| Manipulación y almacenamiento de baterías | Seguir las indicaciones del fabricante. |

---

## 3. Especificaciones técnicas

| Parámetro | Valor |
| :--- | :--- |
| **Nombre del sistema** | E-Bike Management System (EMS) |
| **Patrón arquitectónico** | MVC |
| **Entorno documentado** | Localhost: XAMPP / PHP PDO / MySQL |
| **Acceso a datos** | PHP Data Objects (PDO), consultas preparadas |
| **Modo de errores PDO** | `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` |
| **Variables de sesión** | `$_SESSION['id_usuario']`, `$_SESSION['rol']` |
| **Tablas principales** | `usuarios`, `bicicletas`, `mantenimiento`, `inventario`, `auditoria` |
| **Estados de mantenimiento** | Pendiente, En Proceso, Listo, Crítico |
| **Impuesto aplicado en costos** | 16 % |
| **Búsqueda en mantenimiento** | Por ID de bicicleta, modelo o servicio |
| **Versión de XAMPP** | Cualquiera |
| **Versión de PHP** | Cualquiera |
| **Versión de MySQL / MariaDB** | Cualquiera |
| **Navegadores compatibles** | Cualquiera |
| **Nombre de la base de datos** | `ebike_mantenimiento` |
| **URL base de la aplicación** | `[C:\laragon\www\ebike_mantenimiento]` |
| **Requisitos mínimos de hardware** | No hay requisitos mínimos |
| **Roles de usuario disponibles** | Administrador (confirmado), Técnico (confirmado) |
| **Algoritmo de hash de contraseñas** | `$passwordHash = password_hash($password, PASSWORD_BCRYPT);` |

---

## 4. Instrucciones de instalación / puesta en marcha

1. Instale XAMPP en el equipo.
2. Inicie los servicios **Apache** y **MySQL** desde el panel de control de XAMPP. Verifique que ambos aparezcan en ejecución.
3. Copie la carpeta del proyecto EMS al directorio web de XAMPP (`htdocs`). `[ebike_mantenimiento]`
4. Cree la base de datos en MySQL e importe el script SQL que genera las cinco tablas (`usuarios`, `bicicletas`, `mantenimiento`, `inventario`, `auditoria`) con sus claves foráneas.
5. Configure la conexión PDO con servidor, base de datos, usuario y contraseña. Confirme que `PDO::ATTR_ERRMODE` esté en `PDO::ERRMODE_EXCEPTION`. `[ebike_mantenimiento/config/conexion.php]`
6. Cree el usuario administrador inicial.
7. Abra la aplicación en el navegador desde `[C:\laragon\www\ebike_mantenimiento]`. Debe aparecer el formulario de inicio de sesión (**Figura 1.1**).
8. Verifique la instalación:
   * Inicie sesión con el usuario administrador.
   * Confirme que el Dashboard carga sus indicadores.
   * Abra Mantenimiento, Inventario y Auditoría y verifique que no aparezcan errores.
   * Cierre sesión y confirme que regresa al formulario de acceso.

---

## 5. Guía de operación

### 5.1 Iniciar y cerrar sesión
1. Abra la aplicación e ingrese su correo y contraseña institucionales.
2. Pulse el botón de acceso. El sistema valida las credenciales contra la tabla de usuarios y verifica los hashes de acceso.
3. Si la validación es correcta, el sistema inicia su sesión y lo lleva al Dashboard.
4. Para salir, use la opción de cerrar sesión y confirme en el cuadro de diálogo.

> **[Imagen: Figura 1.1]**  
> *Figura 1.1: Interfaz de autenticación y validación de correo/contraseña.*

> **[Imagen: Figura 1.3]**  
> *Figura 1.3: Confirmación de cierre de sesión.*

### 5.2 Gestionar el perfil
1. Consulte sus datos: nombre, rol, correo y teléfono.
2. Actualice su información personal o cambie su contraseña de acceso desde el panel de perfil.

> **[Imagen: Figura 1.2]**  
> *Figura 1.2: Panel de visualización de perfil.*

### 5.3 Dashboard (Centro de Control Operativo)
1. Revise al inicio del turno los KPI: unidades operativas, entregas programadas y alertas críticas.
2. Los valores se calculan en tiempo real con consultas agregadas sobre las tablas del sistema.
3. Atienda primero las alertas críticas.

> **[Imagen: Figura 2.1]**  
> *Figura 2.1: Vista general del Centro de Control Operativo y KPI.*

### 5.4 Registro de intervenciones (Mantenimiento)

| Acción | Procedimiento |
| :--- | :--- |
| **Buscar** | Escriba en el buscador el ID de la bicicleta, el modelo o el servicio. |
| **Filtrar** | Use el selector de estado: *Todos los estados*, *Pendiente*, *En Proceso*, *Listo* o *Crítico*. |
| **Crear orden** | Pulse **Nueva Orden** y complete el formulario. |
| **Cambiar estado** | En la fila de la unidad, abra el selector de **Actualizar estado** y elija el nuevo estado. El cambio se refleja en la tabla de forma dinámica. |
| **Ver detalle** | Pulse la flecha de la columna **Detalles** para abrir la ficha de la orden. |

La tabla muestra: unidad, modelo, fecha de ingreso, estado actual, selector de estado y acceso a detalles.

> **[Imagen: Figura 2.2]**  
> *Figura 2.2: Filtrado por estados de mantenimiento.*

> **[Imagen: Figura 2.3]**  
> *Figura 2.3: Actualización dinámica de estado en tabla.*

### 5.5 Ficha de diagnóstico y costos
1. Cada orden incluye un desglose técnico con repuestos, horas de mano de obra e impuestos (16 %).
2. El sistema calcula automáticamente el presupuesto total estimado cuando usted modifica estos valores.
3. Registre el diagnóstico completo antes de pasar la orden a *Listo*.

> **[Imagen: Figura 2.4]**  
> *Figura 2.4: Formulario de diagnóstico técnico y desglose de costos.*

### 5.6 Inventario y repuestos
1. Abra el módulo de **Inventario** para ver el catálogo general (frenos hidráulicos, baterías, transmisiones y neumáticos, entre otros).
2. Revise las alertas de bajo stock.
3. Para registrar un repuesto nuevo, abra el modal de alta y complete el código SKU, el costo y los demás datos.
4. Guarde y confirme que el repuesto aparece en el catálogo.

> **[Imagen: Figura 3.1]**  
> *Figura 3.1: Catálogo general de repuestos.*

> **[Imagen: Figura 3.2]**  
> *Figura 3.2: Modal de registro de nuevo repuesto.*

#### 5.6.1 Reglas de uso
* No duplique códigos SKU.
* Un repuesto asociado a registros activos no puede eliminarse.

### 5.7 Auditoría y trazabilidad
1. Abra la línea de tiempo de la unidad que desea revisar.
2. Cada evento muestra el cambio de estado, el responsable en taller, la fecha y la nota de diagnóstico.
3. Use este módulo para reconstruir el historial de una bicicleta eléctrica y resolver reclamos.

> **[Imagen: Figura 3.3]**  
> *Figura 3.3: Línea de tiempo de auditoría y cambios de estado.*

### 5.8 Funciones de administrador
1. Acceda a las opciones exclusivas del rol Administrador desde la barra de navegación superior: **Registrar Técnico** y **Desactivar Técnico**.
2. Para dar de alta a un nuevo técnico, ingrese a **Registrar Técnico** y complete los campos obligatorios: nombre, apellido, correo electrónico, teléfono y contraseña (por defecto: `Tecnico123`).
3. Pulse **Registrar técnico** para guardar la cuenta en la tabla `usuarios` con su contraseña cifrada.
4. Para revocar el acceso de un miembro del personal, ingrese a **Desactivar Técnico**, ubique la cuenta en el listado de técnicos activos y pulse **Desactivar**.
5. Confirme la acción para impedir que el técnico vuelva a iniciar sesión sin eliminar su historial de intervenciones ni romper la integridad referencial.

> **[Imagen: Figura 3.4]**  
> *Figura 3.4: Formulario de registro de nuevos técnicos (rol Administrador).*

> **[Imagen: Figura 3.5]**  
> *Figura 3.5: Panel de desactivación de técnicos con cuenta activa.*

---

## 6. Mantenimiento y limpieza

| Frecuencia | Tarea |
| :--- | :--- |
| **Diaria** | Verificar que Apache y MySQL estén en ejecución. Revisar alertas críticas y de bajo stock. Cerrar sesión al terminar el turno. |
| **Semanal** | Respaldar la base de datos. Revisar los registros de errores de PHP y Apache. Revisar las cuentas de usuario activas. |
| **Mensual** | Probar la restauración de un respaldo. Verificar integridad referencial y espacio en disco. Revisar actualizaciones de XAMPP, PHP y MySQL antes de aplicarlas. |

### Limpieza de datos
* No elimine registros con relaciones activas; el sistema lo impedirá.
* Para dar de baja información, use el procedimiento aprobado.

---

## 7. Resolución de problemas (Troubleshooting)

| Síntoma | Causa probable | Solución |
| :--- | :--- | :--- |
| **No se puede iniciar sesión** | Correo o contraseña incorrectos; usuario inexistente en la tabla de usuarios. | Verifique las credenciales. Si persisten, solicite a un administrador restablecer la contraseña. |
| **La página no carga (error de conexión)** | Apache detenido. | Inicie Apache desde el panel de XAMPP. |
| **Apache no inicia** | Puerto ocupado por otra aplicación. | Cierre el programa que usa el puerto o cambie el puerto de Apache. |
| **Error de conexión a la base de datos** | MySQL detenido o parámetros PDO incorrectos. | Inicie MySQL y revise la configuración de conexión. |
| **Se pierde la sesión o el sistema pide login de nuevo** | Sesión expirada o variables `$_SESSION['id_usuario']` / `$_SESSION['rol']` no inicializadas. | Inicie sesión de nuevo. Si se repite, revise la configuración de sesiones de PHP. |
| **Error al eliminar o actualizar un registro** | Violación de clave foránea: el registro está en uso. PDO lanza una excepción (`ERRMODE_EXCEPTION`). | Revise los registros relacionados. Elimine o reasigne primero los dependientes, o conserve el registro. |
| **El estado de una orden no cambia** | Error al guardar o excepción PDO. | Recargue la página, revise el log de errores y repita el cambio. |
| **El presupuesto total no coincide con lo esperado** | Valores de repuestos u horas incorrectos; el impuesto aplicado es 16 %. | Revise los valores ingresados en la ficha de diagnóstico. |
| **Un repuesto no aparece en el catálogo** | Alta no completada o error en el modal. | Repita el alta y verifique el SKU y el costo. |
| **El dashboard muestra datos vacíos o incorrectos** | Tablas sin datos o fallo en las consultas agregadas. | Verifique que las tablas contengan registros y revise el log de errores. |

> **Nota:** Si el problema persiste: reúna el mensaje de error, la hora y la acción realizada, y escale al responsable técnico.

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

---

## Anexo B. Lista de datos pendientes

* *(Sección reservada para pendientes de documentación o parámetros por confirmar en futuras versiones).*