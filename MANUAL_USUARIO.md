# Manual de usuario

## EMS — Sistema de gestión de mantenimiento de bicicletas eléctricas

**Versión del documento:** 1.0  
**Idioma:** Español  
**Dirigido a:** Administradores, gerentes y técnicos de taller

Este manual explica cómo ingresar y utilizar los módulos disponibles en EMS para consultar la operación del taller, registrar mantenimientos, administrar repuestos y revisar la trazabilidad de las órdenes.

## 1. Alcance del sistema

EMS permite:

- Consultar indicadores y órdenes prioritarias desde el centro de control.
- Crear órdenes de mantenimiento asociadas a una bicicleta de la flota.
- Buscar órdenes, filtrar por estado y cambiar su estado.
- Consultar y actualizar las existencias del inventario, y registrar repuestos.
- Consultar el historial de cambios de estado por orden.
- Mantener los datos del perfil propio.
- Si la cuenta tiene rol **Administrador**, registrar y desactivar cuentas de técnicos.

El sistema usa los estados **Pendiente**, **En proceso**, **Crítico** y **Listo**. Una orden nueva se registra como pendiente. Al marcar una orden como lista, la bicicleta asociada puede volver a figurar como disponible en la flota.

## 2. Requisitos para utilizar EMS

- Un navegador actualizado con JavaScript habilitado.
- Acceso a la dirección web que haya configurado el responsable del sistema.
- Una cuenta activa con rol autorizado. Las cuentas con rol **Usuario** o **Invitado** no tienen acceso operativo.
- Para que aparezcan y se guarden datos, el servidor debe estar conectado a la base de datos del sistema.

Solicite al administrador las credenciales y la dirección de acceso. No comparta su contraseña.

## 3. Iniciar y cerrar sesión

### Iniciar sesión

1. Abra la dirección web de EMS.
2. Escriba su correo electrónico y contraseña.
3. Seleccione **Iniciar sesión**.
4. Si las credenciales son válidas y la cuenta está activa, se abrirá el centro de control.

Si el acceso falla, verifique el correo, la contraseña y que su cuenta siga activa. Si continúa el problema, contacte al administrador. Un rol sin acceso operativo verá una pantalla de acceso no autorizado.

### Cerrar sesión

Abra el menú del usuario en la esquina superior, seleccione **Cerrar sesión** y confirme la salida si el sistema lo solicita. Cierre la sesión al terminar, especialmente en equipos compartidos.

## 4. Navegación general

La navegación principal ofrece estos módulos:

| Módulo | Uso |
| --- | --- |
| **Inicio** | Indicadores del taller, acciones prioritarias, accesos rápidos y gráficas. |
| **Mantenimiento** | Listado de órdenes, búsqueda, filtros, actualización de estado y acceso al detalle. |
| **Inventario** | Consulta, búsqueda, registro de repuestos y actualización de stock. |
| **Auditoría** | Línea de tiempo de cambios de estado de una orden. |
| **Perfil** | Consulta y actualización de los datos de la cuenta propia. |

En pantallas pequeñas, los módulos principales aparecen en la barra inferior. El menú del usuario permite abrir el perfil y cerrar sesión. Las opciones de administración de técnicos están disponibles para administradores.

## 5. Centro de control

La pantalla **Inicio** presenta una vista rápida de la operación:

- **Mantenimientos del equipo:** total de órdenes disponibles.
- **Entregas programadas:** cantidad de órdenes listas.
- **Alertas críticas:** órdenes que requieren atención prioritaria.
- **Acciones prioritarias:** accesos a las órdenes que necesitan seguimiento.
- **Acciones rápidas:** crear una orden, abrir mantenimiento, inventario o auditoría.
- **Gráficas:** tendencia de entradas de los últimos siete días, distribución por tipo y mantenimientos por mes.

Seleccione una tarjeta o **Ver todas** para ir al módulo de mantenimiento. Los indicadores se alimentan de las órdenes cargadas por la aplicación; si no hay conexión, los datos podrían no estar actualizados.

## 6. Órdenes de mantenimiento

### Consultar, buscar y filtrar

1. Abra **Mantenimiento** desde la navegación o desde una acción rápida.
2. Revise las tarjetas de órdenes listas, en proceso y críticas.
3. Use **Buscar ID, modelo o servicio** para localizar una orden por esos datos.
4. Use el selector **Todos los estados** para limitar el listado a pendiente, en proceso, listo o crítico. También puede seleccionar una tarjeta de resumen para filtrar.
5. Si hay más de diez resultados, use **Anterior** y **Siguiente** para recorrer las páginas.
6. Seleccione el botón de detalle de una fila para abrir la orden.

La tabla muestra la unidad, modelo, fecha de ingreso, estado y control de actualización de estado.

### Crear una orden

1. Seleccione **Nueva Orden** en Mantenimiento o **Nueva Orden de Servicio** en Inicio.
2. Describa los síntomas o el problema reportado. Este campo es obligatorio.
3. Seleccione el tipo recomendado: preventivo básico, preventivo completo, correctivo menor, overhaul completo, revisión del sistema eléctrico, cambio de frenos o lubricación de cadena.
4. Si corresponde, escriba el cliente o responsable.
5. Seleccione la bicicleta de la flota. Es obligatorio; espere a que se cargue la lista de unidades.
6. Añada las horas estimadas de mano de obra cuando se conozcan.
7. En **Selección de repuestos**, añada los repuestos necesarios y ajuste las cantidades según el trabajo.
8. Revise el desglose estimado: repuestos, mano de obra, impuestos y total.
9. Seleccione **Guardar Mantenimiento**.

El costo total se calcula en el formulario. La vista muestra una tasa de impuesto del 16 %; confirme que esa tasa corresponda a las reglas aplicables a su operación antes de usar el total como cotización final. La orden queda inicialmente en estado **Pendiente**.

### Cambiar el estado de una orden

1. Localice la orden en la tabla de Mantenimiento.
2. En **Actualizar Estado**, seleccione el nuevo estado: Pendiente, En proceso, Listo o Crítico.
3. El cambio se envía automáticamente al seleccionar la opción.
4. Verifique el estado actualizado en el listado.

Marque **Crítico** cuando el caso requiera atención inmediata. Marque **Listo** cuando el trabajo haya terminado. Cada cambio exitoso puede registrarse en la auditoría con el usuario y la fecha correspondientes.

### Consultar el detalle

Desde el botón de detalle de una fila puede consultar la información almacenada de la orden. La opción permite revisar el diagnóstico, tipo de mantenimiento, bicicleta y costos asociados que estén disponibles.

## 7. Inventario de repuestos

### Consultar y buscar

Abra **Inventario** para ver los repuestos registrados. Use el campo **Buscar repuesto** para filtrar el catálogo. Revise las existencias y las alertas de stock bajo; el umbral depende del stock mínimo configurado para cada artículo.

### Registrar un repuesto

1. Abra el formulario **Nuevo Repuesto / Artículo**.
2. Complete el nombre y el código/SKU, que son obligatorios.
3. Seleccione una categoría: Frenado, Transmisión, Tracción, Energía, Electrónica, Ruedas o General.
4. Indique el stock inicial y el stock mínimo de alerta.
5. Registre el precio de venta. Si dispone del dato, complete también costo de compra, proveedor y costo de mano de obra.
6. Opcionalmente, agregue una URL de imagen. Si se deja vacía, la aplicación asigna una imagen predeterminada por categoría.
7. Seleccione **Guardar en Base de Datos** y espere la confirmación.

Use códigos SKU únicos y consistentes para facilitar la búsqueda y evitar duplicados operativos.

### Actualizar existencias

En la ficha o fila del repuesto, use la acción de edición de stock, escriba la nueva cantidad y confirme. El sistema guarda el nuevo valor en la base de datos. Registre la existencia real después de recibir o consumir unidades.

## 8. Auditoría de reparación

1. Abra **Auditoría**.
2. Seleccione una orden en la lista desplegable. Si hay órdenes disponibles, la primera puede cargarse automáticamente.
3. Revise la línea de tiempo en orden cronológico.

La vista presenta los cambios de estado disponibles, junto con la fecha y el usuario cuando esos datos están registrados. Si todavía no existen eventos de auditoría para una orden, se muestra un hito inicial de recepción con el estado y diagnóstico disponibles. Este hito es una vista de respaldo; no equivale a un cambio histórico registrado.

## 9. Perfil de usuario

1. Abra el menú del usuario y seleccione **Perfil**.
2. Seleccione **Editar perfil**.
3. Actualice nombre, apellido, correo o teléfono según corresponda.
4. Para cambiar la contraseña, complete contraseña nueva y confirmación. Si desea conservar la actual, deje ambos campos vacíos.
5. Si desea cambiar la foto, seleccione una imagen JPG, PNG o WEBP de máximo 2 MB.
6. Guarde los cambios y revise el mensaje de confirmación.

La contraseña nueva debe tener al menos ocho caracteres e incluir una letra mayúscula, una minúscula y un número. El correo y el teléfono no pueden estar asignados a otra cuenta.

## 10. Administración de técnicos

Estas opciones están disponibles únicamente para el rol **Administrador**.

### Registrar un técnico

1. Abra **Registrar Técnico**.
2. Ingrese nombre, apellido, correo y teléfono de diez dígitos.
3. Defina una contraseña que cumpla los requisitos indicados en el formulario y repítala para confirmar. Si se dejan vacías, el sistema utiliza la contraseña predeterminada que informa el formulario; se recomienda establecer una contraseña individual al crear la cuenta.
4. Seleccione la acción de registro y confirme el aviso de éxito.

El correo debe ser único. Las cuentas creadas desde esta pantalla reciben el rol **Técnico** y quedan activas.

### Desactivar un técnico

1. Abra **Desactivar Técnico**.
2. Ubique la cuenta activa por nombre, correo o teléfono.
3. Seleccione **Desactivar** y confirme la acción.

La cuenta desactivada ya no podrá iniciar sesión. Si se desactiva por error o debe restablecerse el acceso, contacte al responsable de la base de datos o al administrador del sistema.

## 11. Recomendaciones de operación

- Registre el problema con información concreta y seleccione la bicicleta correcta antes de guardar.
- Mantenga actualizado el estado de cada orden para que los indicadores reflejen el trabajo del taller.
- Revise el stock mínimo y actualice las cantidades cuando se reciban o utilicen repuestos.
- Consulte la auditoría para verificar quién cambió el estado y cuándo.
- No registre contraseñas, datos de pago ni información sensible en los campos de diagnóstico o notas.
- Cierre sesión cuando termine de usar una estación compartida.

## 12. Solución de problemas

| Situación | Qué hacer |
| --- | --- |
| No puede iniciar sesión | Revise correo y contraseña; confirme con el administrador que la cuenta esté activa y tenga un rol autorizado. |
| No aparecen bicicletas al crear una orden | Espere la carga y vuelva a abrir el formulario. Si persiste, reporte que no se está cargando la flota. |
| No se guarda una orden o un repuesto | Verifique los campos obligatorios y la conexión. Si el error persiste, informe al soporte con el módulo, la hora y la acción realizada. |
| El stock o el estado no se actualiza | Recargue la vista y confirme el dato. Si persiste, comuníquelo al administrador; evite repetir cambios sin verificar el resultado. |
| La auditoría no muestra movimientos | Puede que no haya cambios registrados para esa orden. La pantalla puede mostrar únicamente el hito inicial de recepción. |
| Se muestra un error de conexión | Informe al administrador del sistema; el servicio web y la base de datos deben estar disponibles. |

Al reportar un problema, incluya el módulo, el identificador de la orden o repuesto, la hora aproximada y una descripción breve. No envíe su contraseña.

---

**Documento de referencia para usuarios de EMS.** La disponibilidad de módulos y acciones depende del rol asignado a cada cuenta.
