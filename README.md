# GomeraRD SRL — Sistema de Gestión de Inventario
**Código:** GOMERARD-INV-2026-01
**Dominio Oficial:** [https://gomerasrl.online](https://gomerasrl.online)

## Descripción
**Sistema de Gestión de Inventario** empresarial desarrollado bajo arquitectura MVC (Model-View-Controller) en **PHP 8** y **MySQL 8**, orientado al control de inventario de neumáticos (gomas), entradas, salidas, facturación y reportes operativos.

## Instalación Rápida en Windows
1. Descargue el instalador `GomeraSRL-v1.2.0-win-x64-setup.exe` desde la sección **Releases** de GitHub.
2. Ejecute el asistente de **GomeraRD SRL — Sistema de Gestión de Inventario**.
3. Abra el acceso directo **GomeraRD SRL - Sistema de Gestión de Inventario** para diagnosticar su entorno (XAMPP/PHP/MySQL), vincular `htdocs\GOMERAsrl`, inicializar `gomerard_db` si es necesario y abrir el sistema.

## Arquitectura y Tecnologías
- **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript ES6, AJAX.
- **Backend:** PHP 8, Programación Orientada a Objetos (POO), Patrón MVC, PDO.
- **Base de Datos:** MySQL 8.
- **Servidor:** Apache (XAMPP).

## Directorios Principales
- `/app`: Lógica central, bootstrap.
- `/config`: Archivos de configuración (BD, constantes).
- `/controllers`: Controladores del sistema.
- `/models`: Modelos de acceso a datos.
- `/views`: Vistas e interfaces de usuario.
- `/routes`: Definición de rutas del sistema.
- `/database`: Migraciones o scripts BD.
- `/assets`: Recursos públicos (CSS, JS, imágenes).
- `/uploads`: Archivos subidos al sistema.
- `/docs`: Documentación del proyecto.
- `/sql`: Scripts SQL.
- `/public`: Directorio público y Front Controller.
- `/logs`: Archivos de log.