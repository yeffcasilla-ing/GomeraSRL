# Documentación Técnica - Sistema de Gestión de Inventario GomeraRD SRL 🛠️💻

Esta documentación técnica está dirigida a administradores de sistemas, programadores o personal de tecnología interesados en comprender la arquitectura, la base de datos y la infraestructura detrás del sistema de inventario **GomeraRD SRL (GOMERARD-INV-2026-01)**.

---

## Índice
1. [Arquitectura del Software (Patrón MVC)](#1-arquitectura-del-software-patrón-mvc)
2. [Requisitos e Infraestructura](#2-requisitos-e-infraestructura)
3. [Estructura de Directorios](#3-estructura-de-directorios)
4. [Esquema de Base de Datos (MySQL / MariaDB)](#4-esquema-de-base-de-datos-mysql--mariadb)
5. [Enrutamiento Dinámico y Front Controller](#5-enrutamiento-dinámico-y-front-controller)
6. [Instrucciones de Despliegue a Producción](#6-instrucciones-de-despliegue-a-producción)

---

### 1. Arquitectura del Software (Patrón MVC)
El sistema está construido en **PHP 8 estructurado bajo el patrón de arquitectura Modelo-Vista-Controlador (MVC) puro**. 
* **Modelos (`/models`)**: Interactúan directamente con la base de datos mediante PDO y Prepared Statements (Sentencias preparadas) para evitar la inyección de código SQL (SQL Injection). Implementan transacciones ACID para evitar inconsistencias de inventario.
* **Vistas (`/views`)**: Archivos PHP limpios que renderizan la interfaz gráfica responsiva de usuario utilizando **Bootstrap 5**, fuentes profesionales **Inter** e iconografía vectorial **FontAwesome**. Prohibido incrustar sentencias SQL directas en las vistas.
* **Controladores (`/controllers`)**: Actúan como directores de orquesta. Capturan las peticiones HTTP realizadas por el usuario, cargan el modelo correspondiente, procesan la lógica del negocio y envían los datos procesados a la vista para su impresión.

---

### 2. Requisitos e Infraestructura
* **Servidor Web**: Apache 2.4.
* **Procesador de Scripts**: PHP 8.0, 8.1 o superiores (con extensión `pdo_mysql` habilitada).
* **Motor de Base de Datos**: MySQL 8.0 o MariaDB 10.4.
* **Navegadores**: Google Chrome, Microsoft Edge, Safari, Firefox.

---

### 3. Estructura de Directorios
La jerarquía de carpetas sigue los estándares del desarrollo web modular y seguro:
```text
GOMERAsrl/
├── config/             # Configuración global del sistema
│   ├── config.php      # Definición de constantes de rutas y URL dinámica
│   └── database.php    # Adaptador PDO Singleton para conexión a MySQL
├── app/                # Clases núcleo de la aplicación
│   └── Controller.php  # Clase base encargada de renderizar vistas y modelos
├── controllers/        # Controladores de negocio (MVC)
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── ProductosController.php
│   ├── MovimientosController.php
│   └── UsuariosController.php
├── models/             # Lógica de datos de base de datos (MVC)
│   ├── User.php        # Autenticación y CRUD de usuarios
│   ├── Producto.php    # Catálogo de gomas y gestión de stock
│   └── Movimiento.php  # Registro de entradas/salidas con seguridad transaccional
├── views/              # Interfaces gráficas de usuario (MVC)
│   ├── auth/           # Login
│   ├── dashboard/      # Panel ejecutivo
│   ├── productos/      # Catálogo e Inventario
│   ├── movimientos/    # Formularios e historial de Entradas y Salidas
│   └── reportes/       # Análisis financiero y descarga de CSV
├── assets/             # Recursos públicos estáticos
│   ├── css/            # Estilos personalizados de la plataforma
│   ├── js/             # Scripts e integraciones AJAX
│   └── images/         # Recursos gráficos (incluye logo.png)
├── sql/                # Scripts SQL de base de datos y Seeds de prueba
│   ├── gomerard_db.sql # Schema normalizado con las 8 tablas
│   └── seed_professional_data.sql # Catalogo Seed con 30 gomas profesionales
├── docs/               # Manuales y documentación del proyecto
│   ├── manual_usuario.md
│   └── documentacion_tecnica.md
├── index.php           # Front Controller (Único punto de entrada del sistema)
├── .htaccess           # Reglas de URL amigable y denegación de directorios sensibles
└── LogO.PNG            # Logotipo de respaldo del negocio
```

---

### 4. Esquema de Base de Datos (MySQL / MariaDB)
La base de datos se denomina **`gomerard_db`** y está normalizada en la tercera forma normal (3FN) con 8 tablas seguras y relaciones mediante llaves foráneas (`FOREIGN KEY`) en cascada lógica:

1. **`roles`**: Almacena los perfiles de acceso (`Administrador`, `Encargado de Inventario`, `Operador`).
2. **`usuarios`**: Almacena las cuentas del personal. La contraseña se guarda codificada con la función criptográfica unidireccional no reversible `password_hash()` con el algoritmo de hash **BCRYPT**.
3. **`categorias`**: Segmenta los neumáticos en `Turismo`, `Deportivo`, `SUV`, `Todo Terreno`, `Carga`.
4. **`marcas`**: Catálogo de marcas de neumáticos (`Michelin`, `Bridgestone`, etc.).
5. **`productos`**: Catálogo comercial de modelos de gomas. Incluye código único indexado, medida, descripción técnica y precios.
6. **`inventario`**: Gestiona las existencias reales (`cantidad`) y la ubicación física en almacén para cada neumático.
7. **`movimientos_inventario`**: Registro de auditoría perpetuo e inmutable de cada entrada y salida física con su referencia de documento.
8. **`auditoria`**: Tabla opcional para registrar inicios de sesión e historial de seguridad de los operadores.

---

### 5. Enrutamiento Dinámico y Front Controller
El archivo **`index.php`** centraliza el 100% de las peticiones mediante el método de Front Controller. Esto previene ataques de navegación de directorios y facilita el control de sesiones:
* **Estructura de la URL**: `index.php?controller=[Nombre]&action=[Método]&id=[ID]`
* **Enrutamiento Inteligente en `config/config.php`**: El sistema detecta automáticamente si se está ejecutando de manera local (`localhost`) o en el servidor de producción definitivo (`gomerasrl.online`) para ajustar las constantes de URL absoluta de manera autónoma, previniendo enlaces rotos.

---

### 6. Instrucciones de Despliegue a Producción

Para llevar esta plataforma local a tu servidor de producción en internet (**https://gomerasrl.online**):

1. **Base de Datos en Producción**:
   * Accede al cPanel o panel de administración de tu hosting en internet.
   * Crea una nueva base de datos MySQL (por ejemplo: `gomerasr_gomerard_db`).
   * Crea un usuario de base de datos con una contraseña robusta y asígnale todos los privilegios.
   * Ve a **phpMyAdmin**, selecciona tu nueva base de datos, y haz clic en **Importar**. Sube el archivo `sql/gomerard_db.sql` primero y luego el archivo `sql/seed_professional_data.sql` si deseas llevar el catálogo seed.
2. **Configurar Credenciales de Base de Datos**:
   * Abre el archivo `config/database.php` de producción.
   * Cambia los valores de conexión para que apunten a tu servidor en la nube:
     ```php
     define('DB_HOST', 'localhost'); // El 99% de las veces en hosting es localhost
     define('DB_NAME', 'tu_nombre_base_de_datos');
     define('DB_USER', 'tu_usuario_creado');
     define('DB_PASS', 'tu_contraseña_robusta');
     ```
3. **Subir los Archivos por SFTP o File Manager**:
   * Sube toda la carpeta del código de la aplicación (excluyendo instaladores locales de XAMPP) al directorio público de tu servidor web, usualmente denominado **`public_html`**.
4. **Validación de URL y .htaccess**:
   * Las URL amigables y bloqueos de seguridad del archivo `.htaccess` funcionarán de manera inmediata y transparente gracias al enrutamiento de enrutador dinámico.
   * ¡Tu sistema ya estará listo y sirviendo con HTTPS seguro en **https://gomerasrl.online**!

---

*Desarrollado con altos estándares de calidad por Gemini CLI. Todos los derechos reservados. © 2026.*