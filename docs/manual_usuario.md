# Manual de Usuario - Sistema de Inventario GomeraRD SRL 🚗📦

¡Bienvenido al manual de usuario de **GomeraRD SRL**! Este sistema ha sido diseñado especialmente para gestionar de manera fácil, rápida y segura el inventario de neumáticos de tu negocio. 

A continuación, te explicamos cómo funciona cada parte del sistema paso a paso.

---

## Índice
1. [Cómo ingresar al sistema (Login)](#1-cómo-ingresar-al-sistema-login)
2. [El Panel de Control (Dashboard)](#2-el-panel-de-control-dashboard)
3. [Catálogo de Neumáticos (Inventario)](#3-catálogo-de-neumáticos-inventario)
4. [Registrar entrada de neumáticos (Compras)](#4-registrar-entrada-de-neumáticos-compras)
5. [Registrar salida de neumáticos (Ventas / Despachos)](#5-registrar-salida-de-neumáticos-ventas--despachos)
6. [Reportes y exportar a Excel](#6-reportes-y-exportar-a-excel)
7. [Gestión de Usuarios (Solo Administradores)](#7-gestión-de-usuarios-solo-administradores)

---

### 1. Cómo ingresar al sistema (Login)
Para entrar a la aplicación, abre tu navegador y entra a: [http://localhost/GOMERAsrl/](http://localhost/GOMERAsrl/)

1. Escribe tu **Usuario** (por defecto: `admin`).
2. Escribe tu **Contraseña** (por defecto: `admin`).
3. Haz clic en el botón azul **"Ingresar al Sistema"**.
4. ¡Listo! Ya estás dentro del panel.

*Nota de seguridad: Nunca compartas tu contraseña con nadie. Si eres administrador, puedes cambiar las contraseñas de tu equipo en la sección de Usuarios.*

---

### 2. El Panel de Control (Dashboard)
Es la primera pantalla que verás. Te da un resumen visual e inmediato del estado de tu negocio en tiempo real:
* **Total Productos**: Cuántos modelos de neumáticos diferentes manejas en tu catálogo.
* **Entradas Mes**: La cantidad de gomas que han entrado al almacén este mes por compras.
* **Salidas Mes**: La cantidad de gomas que se han vendido o despachado este mes.
* **Stock Crítico (Alerta Roja)**: Muestra cuántos neumáticos están a punto de agotarse (por debajo del límite mínimo establecido).
* **Últimos Movimientos**: Una tabla al final que muestra las entradas y salidas más recientes, indicando la fecha, la goma, la cantidad, la factura o referencia y qué operador realizó el registro.

---

### 3. Catálogo de Neumáticos (Inventario)
Aquí es donde controlas tus productos. Para acceder, haz clic en **"Inventario"** en el menú izquierdo.

* **Cómo agregar una goma nueva**:
  1. Haz clic en el botón azul **"Agregar Neumático"** (arriba a la derecha).
  2. Llena los datos obligatorios: código único (ej: `GM031`), modelo, marca, categoría, medida (ej: `205/55R16`), precio de compra, precio de venta, el stock mínimo de seguridad y la ubicación (ej: Pasillo A).
  3. Haz clic en **"Guardar Neumático"**. Se creará con stock inicial en `0`.
* **Cómo editar una goma**:
  1. Busca la goma en la tabla y haz clic en el botón azul con un **Lápiz**.
  2. Modifica los datos que desees y haz clic en **"Actualizar Cambios"**.
* **Cómo desactivar una goma**:
  1. Haz clic en el botón rojo con un bote de **Basura**. El neumático se ocultará del catálogo sin perder su historial de ventas o auditorías anteriores.

---

### 4. Registrar entrada de neumáticos (Compras)
Usa este módulo cuando llegue mercancía nueva de tus proveedores para sumar stock. Haz clic en **"Entradas"** en el menú lateral.

1. Haz clic en el botón verde **"Registrar Compra / Entrada"**.
2. **Selecciona el neumático** del menú desplegable (verás el stock actual entre paréntesis).
3. Escribe la **cantidad** que está ingresando físicamente.
4. Ingresa el número de **Factura o Referencia** del proveedor (ej: `FAC-34901`).
5. Escribe observaciones si lo deseas (ej: Proveedor Importadora Dominicana).
6. Haz clic en **"Procesar Entrada"**. El stock de la goma aumentará automáticamente y quedará registrado en tu historial con tu nombre.

---

### 5. Registrar salida de neumáticos (Ventas / Despachos)
Usa este módulo cuando vendas una goma a un cliente o haya un ajuste para restar stock. Haz clic en **"Salidas"** en el menú lateral.

1. Haz clic en el botón rojo **"Registrar Despacho / Salida"**.
2. **Selecciona el neumático** de la lista.
3. Escribe la **cantidad** que va a salir.
4. Ingresa el número de **Venta o Conduce** (ej: `VENTA-5021`).
5. Escribe detalles adicionales (ej: Cliente Toyota Hilux - Instalada en taller).
6. Haz clic en **"Procesar Despacho"**.

⚠️ **¡Control de Seguridad!** El sistema cuenta con protección anti-errores: si intentas despachar una cantidad de neumáticos mayor a la que tienes guardada en tu almacén, el sistema **no te dejará completar el registro** y te avisará con una advertencia roja.

---

### 6. Reportes y exportar a Excel
La pestaña **"Reportes"** te ayuda a auditar el valor comercial de tu negocio y tu mercancía:
* **Gomas en Almacén**: Cantidad física total de neumáticos acumulados.
* **Costo (Inversión Total)**: Cuánto dinero representa toda tu mercancía a precio de costo (tu inversión real en almacén).
* **Valor Venta (Retorno)**: Cuánto dinero recuperarás al vender todas las gomas a precio de venta al público.
* **Margen / Ganancia**: El beneficio neto estimado que generará tu inventario completo al ser vendido.
* **Resumen por Marca**: Una tabla compacta que te indica qué marcas tienes en almacén, cuántas unidades de cada una y cuál es la ganancia esperada por marca.
* **Descarga en Excel**: Haz clic en el botón azul **"Exportar Catálogo a Excel"** arriba a la derecha. Descargará instantáneamente un archivo `.csv` con todas tus gomas, medidas, precios y stock listo para abrirse y editarse en Microsoft Excel.

---

### 7. Gestión de Usuarios (Solo Administradores)
La sección **"Usuarios"** te permite dar de alta a tus empleados para que registren movimientos de inventario:

* **Roles del sistema**:
  1. **Administrador**: Acceso total al sistema, control de inventario, entradas, salidas, reportes financieros y gestión de cuentas de usuarios.
  2. **Encargado de Inventario**: Puede ver estadísticas, registrar entradas y salidas de stock, y ver el catálogo. No tiene acceso a reportes financieros avanzados ni a crear usuarios.
  3. **Operador**: Perfil para auxiliares de taller. Pueden consultar stock y registrar salidas autorizadas.
* **Crear nuevo usuario**:
  1. Haz clic en **"Agregar Nuevo Usuario"**.
  2. Ingresa su nombre, un usuario único de acceso (ej: `mrodriguez`), una contraseña segura y asígnale un rol de permisos.
  3. Haz clic en **"Crear Cuenta"**.

---

*Desarrollado y mantenido con éxito por Gemini CLI para GomeraRD SRL. © 2026.*