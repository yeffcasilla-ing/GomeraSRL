# Modelo Entidad-Relacion (MER) y Diccionario de Datos 📊🗄️

Este documento describe formalmente la base de datos relacional del sistema de inventario **GomeraRD SRL (GOMERARD-INV-2026-01)**, incluyendo la representación textual del diagrama E-R, las cardinalidades entre entidades, y las especificaciones de almacenamiento.

---

## 1. Modelo Entidad-Relación (Diagrama E-R Textual)

El modelo relacional del sistema está compuesto por **5 entidades principales** (Tablas) altamente vinculadas que garantizan la integridad de datos de la gomera:

### A. Listado de Entidades y sus Atributos

1. **PRODUCTOS (Catálogo de Neumáticos)**:
   * `id` (Entero, Clave Primaria - PK, Auto-incrementable)
   * `categoria_id` (Entero, Clave Foránea - FK)
   * `marca_id` (Entero, Clave Foránea - FK)
   * `codigo` (Texto, Único - UNIQUE, Obligatorio)
   * `nombre` (Texto, Obligatorio)
   * `medida` (Texto, Obligatorio)
   * `descripcion` (Texto Largo, Opcional)
   * `precio_compra` (Decimal, Obligatorio)
   * `precio_venta` (Decimal, Obligatorio)
   * `stock_minimo` (Entero, Obligatorio)
   * `estado` (Enum: 'activo', 'inactivo')

2. **INVENTARIO (Stock Físico y Ubicaciones)**:
   * `id` (Entero, Clave Primaria - PK, Auto-incrementable)
   * `producto_id` (Entero, Clave Foránea - FK, Único - UNIQUE)
   * `cantidad` (Entero, Obligatorio, Default 0)
   * `ubicacion` (Texto, Opcional)

3. **MARCAS (Fabricantes de Gomas)**:
   * `id` (Entero, Clave Primaria - PK, Auto-incrementable)
   * `nombre` (Texto, Obligatorio)
   * `estado` (Enum: 'activo', 'inactivo')

4. **CATEGORIAS (Segmentación por Tipo de Vehículo)**:
   * `id` (Entero, Clave Primaria - PK, Auto-incrementable)
   * `nombre` (Texto, Obligatorio)
   * `descripcion` (Texto Largo, Opcional)
   * `estado` (Enum: 'activo', 'inactivo')

5. **MOVIMIENTOS_INVENTARIO (Kardex e Historial Transaccional)**:
   * `id` (Entero, Clave Primaria - PK, Auto-incrementable)
   * `producto_id` (Entero, Clave Foránea - FK)
   * `usuario_id` (Entero, Clave Foránea - FK)
   * `tipo_movimiento` (Enum: 'entrada', 'salida')
   * `cantidad` (Entero, Obligatorio)
   * `referencia` (Texto, Obligatorio)
   * `observaciones` (Texto Largo, Opcional)
   * `fecha_movimiento` (Timestamp, Obligatorio)

---

### B. Relaciones y Cardinalidades

* **Relación MARCAS ──► PRODUCTOS**  
  * **Cardinalidad**: `1 a N` (Uno a Muchos)  
  * **Descripción**: Una marca (ej. Michelin) puede estar asociada a **muchos** modelos de neumáticos en el catálogo, pero un modelo de neumático pertenece obligatoriamente a **una sola** marca.

* **Relación CATEGORIAS ──► PRODUCTOS**  
  * **Cardinalidad**: `1 a N` (Uno a Muchos)  
  * **Descripción**: Una categoría de vehículo (ej. Todo Terreno) puede contener **muchos** neumáticos, pero un neumático específico pertenece obligatoriamente a **una sola** categoría.

* **Relación PRODUCTOS ◄──► INVENTARIO**  
  * **Cardinalidad**: `1 a 1` (Uno a Uno)  
  * **Descripción**: Un neumático del catálogo tiene **un único** registro de inventario asociado que controla sus existencias físicas reales, y una celda de inventario pertenece a **un único** neumático.

* **Relación PRODUCTOS ──► MOVIMIENTOS_INVENTARIO**  
  * **Cardinalidad**: `1 a N` (Uno a Muchos)  
  * **Descripción**: Un neumático puede registrar **muchos** movimientos históricos de entrada (compras) o salida (ventas) a lo largo del tiempo; pero un movimiento individual está asociado a **un solo** neumático.

---

## 2. Diccionario de Datos

A continuación se detallan las restricciones, tamaños, tipos de datos y descripciones para **dos de las entidades clave** del sistema: `productos` e `inventario`.

### Tabla: `productos` (Ficha del Catálogo de Gomas)

| Campo | Tipo de Dato | Tamaño | Restricción | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| **`id`** | `INT` | 11 | `PRIMARY KEY`, `AUTO_INCREMENT`, `NOT NULL` | Identificador único numérico e incremental del neumático. |
| **`categoria_id`** | `INT` | 11 | `FOREIGN KEY` (Referencias `categorias.id`), `NOT NULL` | Llave foránea para clasificar el tipo de vehículo (Turismo, SUV, etc.). |
| **`marca_id`** | `INT` | 11 | `FOREIGN KEY` (Referencias `marcas.id`), `NOT NULL` | Llave foránea para asociarlo con el fabricante (Michelin, Pirelli, etc.). |
| **`codigo`** | `VARCHAR` | 50 | `UNIQUE`, `NOT NULL` | Código único indexado de referencia comercial (ej. SKU o Código de Barra: `GM001`). |
| **`nombre`** | `VARCHAR` | 100 | `NOT NULL` | Modelo comercial del neumático (ej: `Pilot Sport 5`). |
| **`medida`** | `VARCHAR` | 50 | `NOT NULL` | Medida técnica de la goma (ej: `205/55R16`). |
| **`descripcion`** | `TEXT` | N/A | `NULL` | Ficha técnica detallada, índices de carga, velocidad y estructura. |
| **`precio_compra`**| `DECIMAL` | 10,2 | `NOT NULL` | Costo de compra unitario en pesos dominicanos (RD$). |
| **`precio_venta`** | `DECIMAL` | 10,2 | `NOT NULL` | Precio de venta al público sugerido en pesos dominicanos (RD$). |
| **`stock_minimo`** | `INT` | 11 | `NOT NULL`, `DEFAULT 5` | Cantidad mínima en almacén tolerada antes de disparar la alarma roja. |
| **`imagen`** | `VARCHAR` | 255 | `NULL` | Ruta de la fotografía del neumático (almacenada en el servidor). |
| **`estado`** | `ENUM` | 'activo','inactivo'| `NOT NULL`, `DEFAULT 'activo'` | Control de estado para dar de baja (Soft Delete) sin perder registros antiguos. |

---

### Tabla: `inventario` (Control de Existencias Físicas)

| Campo | Tipo de Dato | Tamaño | Restricción | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| **`id`** | `INT` | 11 | `PRIMARY KEY`, `AUTO_INCREMENT`, `NOT NULL` | Identificador único del registro físico de stock. |
| **`producto_id`** | `INT` | 11 | `FOREIGN KEY` (Referencias `productos.id`), `UNIQUE`, `NOT NULL` | Vinculación uno a uno obligatoria con el catálogo de neumáticos. |
| **`cantidad`** | `INT` | 11 | `NOT NULL`, `DEFAULT 0` | Cantidad física disponible del neumático en almacén. |
| **`ubicacion`** | `VARCHAR` | 100 | `NULL` | Coordenada física dentro de la tienda (ej: `Pasillo A - Estante 2 - Nivel 1`). |
| **`updated_at`** | `TIMESTAMP` | N/A | `DEFAULT CURRENT_TIMESTAMP`, `ON UPDATE` | Fecha y hora de la última vez que se alteró la cantidad o la ubicación de la goma. |

---

*Documento técnico de análisis de base de datos para GomeraRD SRL. © 2026.*